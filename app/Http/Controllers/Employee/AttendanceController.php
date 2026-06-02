<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\WorkLocation;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function show(Request $request): View
    {
        return view('employee.attendance.show', [
            'employee' => $request->user()->employee?->load('shift'),
            'location' => WorkLocation::where('is_active', true)->first(),
            'attendance' => Attendance::where('user_id', $request->user()->id)->whereDate('attendance_date', now())->first(),
        ]);
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'image', 'max:4096'],
        ]);

        abort_if(Attendance::where('user_id', $request->user()->id)->whereDate('attendance_date', now())->exists(), 422, 'Anda sudah check-in hari ini.');

        $employee = $request->user()->employee?->load('shift');
        abort_unless($employee?->shift, 422, 'Shift karyawan belum diatur.');

        $location = WorkLocation::where('is_active', true)->first();
        abort_unless($location, 422, 'Lokasi kantor aktif belum tersedia.');

        $distance = self::distanceInMeters($validated['latitude'], $validated['longitude'], $location->latitude, $location->longitude);
        $insideRadius = $distance <= $location->radius;
        $lateLimit = Carbon::parse(now()->toDateString().' '.$employee->shift->start_time->format('H:i'))->addMinutes($employee->shift->late_tolerance_minutes);
        $status = $insideRadius ? (now()->greaterThan($lateLimit) ? 'late' : 'present') : 'pending_review';

        Attendance::create([
            'user_id' => $request->user()->id,
            'work_location_id' => $location->id,
            'shift_id' => $employee->shift_id,
            'attendance_date' => now()->toDateString(),
            'check_in_time' => now()->format('H:i:s'),
            'check_in_latitude' => $validated['latitude'],
            'check_in_longitude' => $validated['longitude'],
            'check_in_distance' => round($distance, 2),
            'check_in_photo' => $request->file('photo')->store('attendances/check-in', 'public'),
            'status' => $status,
            'location_status' => $insideRadius ? 'valid' : 'outside_radius',
        ]);

        return redirect()->route('employee.attendance.show')->with('success', 'Check-in berhasil direkam.');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $attendance = Attendance::where('user_id', $request->user()->id)->whereDate('attendance_date', now())->firstOrFail();
        abort_if($attendance->check_out_time, 422, 'Anda sudah check-out hari ini.');

        $location = $attendance->workLocation ?? WorkLocation::where('is_active', true)->first();
        $distance = $location ? self::distanceInMeters($validated['latitude'], $validated['longitude'], $location->latitude, $location->longitude) : null;
        $checkIn = Carbon::parse($attendance->attendance_date->format('Y-m-d').' '.$attendance->check_in_time->format('H:i:s'));
        $checkOut = now();

        $attendance->update([
            'check_out_time' => $checkOut->format('H:i:s'),
            'check_out_latitude' => $validated['latitude'],
            'check_out_longitude' => $validated['longitude'],
            'check_out_distance' => $distance !== null ? round($distance, 2) : null,
            'check_out_photo' => $request->file('photo')?->store('attendances/check-out', 'public'),
            'total_work_minutes' => max(0, $checkIn->diffInMinutes($checkOut)),
        ]);

        return redirect()->route('employee.attendance.show')->with('success', 'Check-out berhasil direkam.');
    }

    public function history(Request $request): View
    {
        $month = $request->month ?: now()->format('Y-m');

        return view('employee.attendance.history', [
            'month' => $month,
            'attendances' => Attendance::where('user_id', $request->user()->id)
                ->whereYear('attendance_date', substr($month, 0, 4))
                ->whereMonth('attendance_date', substr($month, 5, 2))
                ->latest('attendance_date')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public static function distanceInMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lonDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
