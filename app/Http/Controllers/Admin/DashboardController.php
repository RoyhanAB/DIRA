<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\CarbonPeriod;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();
        $totalActive = Employee::where('status', 'active')->count();
        $checkedUserIds = Attendance::whereDate('attendance_date', $today)->pluck('user_id');
        $approvedLeaveToday = LeaveRequest::where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $stats = [
            'active_employees' => $totalActive,
            'present_today' => Attendance::whereDate('attendance_date', $today)->where('status', 'present')->count(),
            'late_today' => Attendance::whereDate('attendance_date', $today)->where('status', 'late')->count(),
            'leave_today' => $approvedLeaveToday,
            'not_checked_in' => max(0, $totalActive - $checkedUserIds->unique()->count() - $approvedLeaveToday),
            'pending_review' => Attendance::whereDate('attendance_date', $today)->where('status', 'pending_review')->count(),
            'pending_leaves' => LeaveRequest::where('status', 'pending')->count(),
        ];
        $stats['attendance_rate'] = $totalActive > 0
            ? round((($stats['present_today'] + $stats['late_today'] + $stats['leave_today']) / $totalActive) * 100)
            : 0;

        $period = CarbonPeriod::create(now()->subDays(6), now());
        $chart = collect($period)->map(function ($date) {
            $day = $date->toDateString();

            return [
                'label' => $date->format('d M'),
                'present' => Attendance::whereDate('attendance_date', $day)->where('status', 'present')->count(),
                'late' => Attendance::whereDate('attendance_date', $day)->where('status', 'late')->count(),
                'leave' => Attendance::whereDate('attendance_date', $day)->whereIn('status', ['permission', 'sick', 'leave'])->count(),
            ];
        });

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'recentAttendances' => Attendance::with(['user.employee.department', 'shift'])->latest()->limit(8)->get(),
            'recentLeaves' => LeaveRequest::with('user.employee.department')->latest()->limit(6)->get(),
            'reviewAttendances' => Attendance::with(['user.employee.department', 'shift'])
                ->where('status', 'pending_review')
                ->latest()
                ->limit(4)
                ->get(),
        ]);
    }
}
