<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use App\Models\WorkLocation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAttendanceReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_outside_radius_attendance(): void
    {
        [$admin, $attendance] = $this->pendingAttendance();

        $response = $this->actingAs($admin)->post(route('admin.attendances.approve-location', $attendance), [
            'admin_note' => 'Selfie dan konteks sudah valid.',
        ]);

        $response->assertRedirect(route('admin.attendances.show', $attendance));
        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'present',
            'location_status' => 'valid',
            'admin_note' => 'Selfie dan konteks sudah valid.',
        ]);
    }

    public function test_admin_can_reject_outside_radius_attendance(): void
    {
        [$admin, $attendance] = $this->pendingAttendance();

        $response = $this->actingAs($admin)->post(route('admin.attendances.reject-location', $attendance), [
            'admin_note' => 'Lokasi tidak sesuai jadwal kerja.',
        ]);

        $response->assertRedirect(route('admin.attendances.show', $attendance));
        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'absent',
            'location_status' => 'outside_radius',
            'admin_note' => 'Lokasi tidak sesuai jadwal kerja.',
        ]);
    }

    public function test_reports_can_filter_by_location_status(): void
    {
        [$admin, $outsideAttendance, $validAttendance] = $this->attendancePair();

        $response = $this->actingAs($admin)->get(route('admin.attendances.reports', [
            'location_status' => 'outside_radius',
        ]));

        $response->assertOk();
        $response->assertSee('<p class="font-black text-slate-950">'.$outsideAttendance->user->name.'</p>', false);
        $response->assertDontSee('<p class="font-black text-slate-950">'.$validAttendance->user->name.'</p>', false);
    }

    private function pendingAttendance(): array
    {
        [$admin, $outsideAttendance] = $this->attendancePair();

        return [$admin, $outsideAttendance];
    }

    private function attendancePair(): array
    {
        $admin = User::factory()->create(['role' => 'owner']);
        $shift = Shift::create([
            'name' => 'Shift Pagi',
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
            'late_tolerance_minutes' => 10,
            'checkout_tolerance_minutes' => 0,
            'is_active' => true,
        ]);
        $location = WorkLocation::create([
            'name' => 'Kantor Utama',
            'latitude' => -6.2000000,
            'longitude' => 106.8166660,
            'radius' => 100,
            'is_active' => true,
        ]);
        $outsideUser = User::factory()->create(['name' => 'Karyawan Luar Radius', 'role' => 'employee']);
        $validUser = User::factory()->create(['name' => 'Karyawan Valid', 'role' => 'employee']);

        Employee::create([
            'user_id' => $outsideUser->id,
            'employee_code' => 'EMP-OUT',
            'shift_id' => $shift->id,
            'status' => 'active',
        ]);
        Employee::create([
            'user_id' => $validUser->id,
            'employee_code' => 'EMP-VAL',
            'shift_id' => $shift->id,
            'status' => 'active',
        ]);

        $outsideAttendance = Attendance::create([
            'user_id' => $outsideUser->id,
            'work_location_id' => $location->id,
            'shift_id' => $shift->id,
            'attendance_date' => now()->toDateString(),
            'check_in_time' => '08:05:00',
            'check_in_latitude' => -6.2500000,
            'check_in_longitude' => 106.8500000,
            'check_in_distance' => 6500,
            'status' => 'pending_review',
            'location_status' => 'outside_radius',
        ]);
        $validAttendance = Attendance::create([
            'user_id' => $validUser->id,
            'work_location_id' => $location->id,
            'shift_id' => $shift->id,
            'attendance_date' => now()->toDateString(),
            'check_in_time' => '08:02:00',
            'check_in_latitude' => -6.2000000,
            'check_in_longitude' => 106.8166660,
            'check_in_distance' => 0,
            'status' => 'present',
            'location_status' => 'valid',
        ]);

        return [$admin, $outsideAttendance, $validAttendance];
    }
}
