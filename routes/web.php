<?php

use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LeaveRequestController as AdminLeaveRequestController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\WorkLocationController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Employee\AttendanceController as EmployeeAttendanceController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\LeaveRequestController as EmployeeLeaveRequestController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});
Route::get('/health', HealthController::class)->name('health');

Route::get('/dashboard', DashboardRedirectController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:owner,admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::resource('employees', EmployeeController::class);
    Route::post('/employees/{employee}/reset-password', [EmployeeController::class, 'resetPassword'])->name('employees.reset-password');
    Route::resource('departments', DepartmentController::class)->except('show');
    Route::resource('positions', PositionController::class)->except('show');
    Route::resource('shifts', ShiftController::class)->except('show');
    Route::resource('work-locations', WorkLocationController::class)->except('show');
    Route::get('/attendances/today', [AdminAttendanceController::class, 'today'])->name('attendances.today');
    Route::get('/attendances/reports', [AdminAttendanceController::class, 'reports'])->name('attendances.reports');
    Route::get('/attendances/reports/excel', [AdminAttendanceController::class, 'exportExcel'])->name('attendances.export-excel');
    Route::get('/attendances/reports/pdf', [AdminAttendanceController::class, 'exportPdf'])->name('attendances.export-pdf');
    Route::post('/attendances/{attendance}/approve-location', [AdminAttendanceController::class, 'approveLocation'])->name('attendances.approve-location');
    Route::post('/attendances/{attendance}/reject-location', [AdminAttendanceController::class, 'rejectLocation'])->name('attendances.reject-location');
    Route::get('/attendances/{attendance}', [AdminAttendanceController::class, 'show'])->name('attendances.show');
    Route::get('/leave-requests', [AdminLeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::post('/leave-requests/{leaveRequest}/approve', [AdminLeaveRequestController::class, 'approve'])->name('leave-requests.approve');
    Route::post('/leave-requests/{leaveRequest}/reject', [AdminLeaveRequestController::class, 'reject'])->name('leave-requests.reject');
    Route::get('/audit-logs', AuditLogController::class)->name('audit-logs.index');
});

Route::middleware(['auth', 'verified', 'role:employee'])->prefix('employee')->name('employee.')->group(function (): void {
    Route::get('/dashboard', EmployeeDashboardController::class)->name('dashboard');
    Route::get('/attendance', [EmployeeAttendanceController::class, 'show'])->name('attendance.show');
    Route::post('/attendance/check-in', [EmployeeAttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [EmployeeAttendanceController::class, 'checkOut'])->name('attendance.check-out');
    Route::get('/attendance/history', [EmployeeAttendanceController::class, 'history'])->name('attendance.history');
    Route::resource('leave-requests', EmployeeLeaveRequestController::class)->only(['index', 'create', 'store']);
});

require __DIR__.'/auth.php';
