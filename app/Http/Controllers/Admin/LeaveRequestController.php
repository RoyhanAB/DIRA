<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Support\Audit;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = LeaveRequest::with('user.employee.department')
            ->when($request->status, fn ($query, $value) => $query->where('status', $value))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.leave-requests.index', compact('requests'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate(['admin_note' => ['nullable', 'string']]);

        DB::transaction(function () use ($leaveRequest, $validated, $request): void {
            $leaveRequest->update([
                'status' => 'approved',
                'admin_note' => $validated['admin_note'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            foreach (CarbonPeriod::create($leaveRequest->start_date, $leaveRequest->end_date) as $date) {
                Attendance::updateOrCreate(
                    ['user_id' => $leaveRequest->user_id, 'attendance_date' => $date->toDateString()],
                    [
                        'shift_id' => $leaveRequest->user->employee?->shift_id,
                        'status' => $leaveRequest->type,
                        'location_status' => 'valid',
                        'admin_note' => $leaveRequest->reason,
                    ],
                );
            }

            Audit::log($request, 'leave_request_approved', 'Menyetujui pengajuan '.str($leaveRequest->type)->replace('_', ' ').' milik '.$leaveRequest->user->name.'.', $leaveRequest, [
                'start_date' => $leaveRequest->start_date->toDateString(),
                'end_date' => $leaveRequest->end_date->toDateString(),
            ]);
        });

        return back()->with('success', 'Pengajuan disetujui dan masuk ke laporan absensi.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate(['admin_note' => ['nullable', 'string']]);

        $leaveRequest->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);
        Audit::log($request, 'leave_request_rejected', 'Menolak pengajuan '.str($leaveRequest->type)->replace('_', ' ').' milik '.$leaveRequest->user->name.'.', $leaveRequest, [
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }
}
