<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AttendanceReportExport;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class AttendanceController extends Controller
{
    public function today(): View
    {
        $today = now()->toDateString();
        $employees = Employee::with(['user', 'department', 'shift'])->where('status', 'active')->orderBy('employee_code')->get();
        $attendances = Attendance::whereDate('attendance_date', $today)->get()->keyBy('user_id');

        return view('admin.attendances.today', compact('employees', 'attendances'));
    }

    public function reports(Request $request): View
    {
        return view('admin.attendances.reports', [
            'attendances' => $this->reportQuery($request)->paginate(20)->withQueryString(),
            'employees' => User::where('role', 'employee')->orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
            'filters' => $request->all(),
        ]);
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load(['user.employee.department', 'shift', 'workLocation']);

        return view('admin.attendances.show', compact('attendance'));
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(new AttendanceReportExport($this->reportRows($request)), 'laporan-absensi.xlsx');
    }

    public function exportPdf(Request $request): Response
    {
        $pdf = Pdf::loadView('admin.attendances.pdf', ['rows' => $this->reportRows($request)]);

        return $pdf->download('laporan-absensi.pdf');
    }

    private function reportQuery(Request $request)
    {
        return Attendance::with(['user.employee.department', 'shift'])
            ->when($request->start_date, fn ($query, $value) => $query->whereDate('attendance_date', '>=', $value))
            ->when($request->end_date, fn ($query, $value) => $query->whereDate('attendance_date', '<=', $value))
            ->when($request->user_id, fn ($query, $value) => $query->where('user_id', $value))
            ->when($request->shift_id, fn ($query, $value) => $query->where('shift_id', $value))
            ->when($request->status, fn ($query, $value) => $query->where('status', $value))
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
}
