<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiraSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render_for_owner(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@hadirin.test')->firstOrFail();

        foreach ([
            route('admin.dashboard'),
            route('admin.employees.index'),
            route('admin.departments.index'),
            route('admin.positions.index'),
            route('admin.shifts.index'),
            route('admin.work-locations.index'),
            route('admin.attendances.today'),
            route('admin.attendances.reports'),
            route('admin.leave-requests.index'),
        ] as $url) {
            $this->actingAs($owner)->get($url)->assertOk();
        }
    }

    public function test_employee_pages_render_for_employee(): void
    {
        $this->seed();
        $employee = User::where('email', 'employee@hadirin.test')->firstOrFail();

        foreach ([
            route('employee.dashboard'),
            route('employee.attendance.show'),
            route('employee.attendance.history'),
            route('employee.leave-requests.index'),
            route('employee.leave-requests.create'),
        ] as $url) {
            $this->actingAs($employee)->get($url)->assertOk();
        }
    }
}
