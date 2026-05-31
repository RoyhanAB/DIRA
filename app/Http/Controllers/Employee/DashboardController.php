<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('employee.shift');

        return view('employee.dashboard', [
            'user' => $user,
            'todayAttendance' => Attendance::where('user_id', $user->id)->whereDate('attendance_date', now())->first(),
            'recentAttendances' => Attendance::where('user_id', $user->id)->latest('attendance_date')->limit(5)->get(),
            'recentLeaves' => LeaveRequest::where('user_id', $user->id)->latest()->limit(3)->get(),
        ]);
    }
}
