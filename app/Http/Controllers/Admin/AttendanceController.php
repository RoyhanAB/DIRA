<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AttendanceReportExport;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use App\Support\Audit;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class AttendanceController extends Controller
{
    public function today(Request $request): View
    {
        $date = $request->date ?: now()->toDateString();
        $employees = Employee::with(['user', 'department', 'shift'])
            ->where('status', 'active')
            ->when($request->department_id, fn ($query, $value) => $query->where('department_id', $value))
            ->orderBy('employee_code')
            ->get();
        $attendances = Attendance::whereDate('attendance_date', $date)
            ->whereIn('user_id', $employees->pluck('user_id'))
            ->get()
            ->keyBy('user_id');
        $summaryEmployees = $employees;

        if ($request->status) {
            $employees = $employees->filter(function (Employee $employee) use ($attendances, $request): bool {
                $status = $attendances->get($employee->user_id)?->status ?? 'absent';

                return $status === $request->status;
            });
        }

        return view('admin.attendances.today', [
            'employees' => $employees,
            'attendances' => $attendances,
            'departments' => Department::orderBy('name')->get(),
            'date' => $date,
            'summary' => [
                'total' => $summaryEmployees->count(),
                'present' => $attendances->where('status', 'present')->count(),
                'late' => $attendances->where('status', 'late')->count(),
                'leave' => $attendances->whereIn('status', ['permission', 'sick', 'leave'])->count(),
                'pending_review' => $attendances->where('status', 'pending_review')->count(),
                'absent' => max(0, $summaryEmployees->count() - $attendances->count()),
            ],
        ]);
    }

    public function reports(Request $request): View
    {
        return view('admin.attendances.reports', [
            'attendances' => $this->reportQuery($request)->paginate(20)->withQueryString(),
            'employees' => User::where('role', 'employee')->orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'filters' => $request->all(),
            'summary' => [
                'present' => (clone $this->reportQuery($request))->where('status', 'present')->count(),
                'late' => (clone $this->reportQuery($request))->where('status', 'late')->count(),
                'leave' => (clone $this->reportQuery($request))->whereIn('status', ['permission', 'sick', 'leave'])->count(),
                'absent' => (clone $this->reportQuery($request))->where('status', 'absent')->count(),
                'outside_radius' => (clone $this->reportQuery($request))->where('location_status', 'outside_radius')->count(),
            ],
        ]);
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load(['user.employee.department', 'shift', 'workLocation']);

        return view('admin.attendances.show', compact('attendance'));
    }

    public function approveLocation(Request $request, Attendance $attendance): RedirectResponse
    {
        $validated = $request->validate(['admin_note' => ['nullable', 'string', 'max:1000']]);
        $attendance->load('shift');

        $attendance->update([
            'status' => $this->statusFromCheckIn($attendance),
            'location_status' => 'valid',
            'admin_note' => $validated['admin_note'] ?? 'Lokasi disetujui admin.',
        ]);
        Audit::log($request, 'attendance_location_approved', 'Memvalidasi absensi luar radius milik '.$attendance->user->name.'.', $attendance, [
            'status' => $attendance->status,
            'location_status' => $attendance->location_status,
        ]);

        return redirect()->route('admin.attendances.show', $attendance)->with('success', 'Absensi luar radius sudah divalidasi.');
    }

    public function rejectLocation(Request $request, Attendance $attendance): RedirectResponse
    {
        $validated = $request->validate(['admin_note' => ['required', 'string', 'max:1000']]);

        $attendance->update([
            'status' => 'absent',
            'location_status' => 'outside_radius',
            'admin_note' => $validated['admin_note'],
        ]);
        Audit::log($request, 'attendance_location_rejected', 'Menolak absensi luar radius milik '.$attendance->user->name.'.', $attendance, [
            'reason' => $validated['admin_note'],
        ]);

        return redirect()->route('admin.attendances.show', $attendance)->with('success', 'Absensi luar radius ditolak dan ditandai tidak hadir.');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(new AttendanceReportExport($this->reportRows($request)), 'laporan-absensi.xlsx');
    }

    public function exportPdf(Request $request): Response
    {
        $pdf = Pdf::loadView('admin.attendances.pdf', [
            'rows' => $this->reportRows($request),
            'summary' => [
                'present' => (clone $this->reportQuery($request))->where('status', 'present')->count(),
                'late' => (clone $this->reportQuery($request))->where('status', 'late')->count(),
                'leave' => (clone $this->reportQuery($request))->whereIn('status', ['permission', 'sick', 'leave'])->count(),
                'absent' => (clone $this->reportQuery($request))->where('status', 'absent')->count(),
                'outside_radius' => (clone $this->reportQuery($request))->where('location_status', 'outside_radius')->count(),
            ],
            'filters' => $request->only(['start_date', 'end_date', 'user_id', 'department_id', 'status', 'location_status']),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-absensi.pdf');
    }

    private function reportQuery(Request $request)
    {
        return Attendance::with(['user.employee.department', 'shift'])
            ->when($request->start_date, fn ($query, $value) => $query->whereDate('attendance_date', '>=', $value))
            ->when($request->end_date, fn ($query, $value) => $query->whereDate('attendance_date', '<=', $value))
            ->when($request->user_id, fn ($query, $value) => $query->where('user_id', $value))
            ->when($request->shift_id, fn ($query, $value) => $query->where('shift_id', $value))
            ->when($request->status, function ($query, $value) {
                return $value === 'outside_radius'
                    ? $query->where('location_status', 'outside_radius')
                    : $query->where('status', $value);
            })
            ->when($request->location_status, fn ($query, $value) => $query->where('location_status', $value))
            ->when($request->department_id, fn ($query, $value) => $query->whereHas('user.employee', fn ($employee) => $employee->where('department_id', $value)))
            ->latest('attendance_date');
    }

    private function reportRows(Request $request): Collection
    {
        return $this->reportQuery($request)->get()->map(fn (Attendance $attendance) => [
            'Nama' => $attendance->user->name,
            'Tanggal' => $attendance->attendance_date->format('Y-m-d'),
            'Shift' => $attendance->shift?->name ?? '-',
            'Jam masuk' => $attendance->check_in_time?->format('H:i') ?? '-',
            'Jam keluar' => $attendance->check_out_time?->format('H:i') ?? '-',
            'Status' => $attendance->status,
            'Lokasi' => $attendance->location_status,
            'Jarak' => $attendance->check_in_distance ? $attendance->check_in_distance.' m' : '-',
            'Total menit' => $attendance->total_work_minutes ?? 0,
            'Keterangan' => $attendance->admin_note ?? '',
        ]);
    }

    private function statusFromCheckIn(Attendance $attendance): string
    {
        if (! $attendance->shift || ! $attendance->check_in_time) {
            return 'present';
        }

        $checkIn = Carbon::parse($attendance->attendance_date->toDateString().' '.$attendance->check_in_time->format('H:i:s'));
        $lateLimit = Carbon::parse($attendance->attendance_date->toDateString().' '.$attendance->shift->start_time->format('H:i:s'))
            ->addMinutes($attendance->shift->late_tolerance_minutes);

        return $checkIn->greaterThan($lateLimit) ? 'late' : 'present';
    }
}
