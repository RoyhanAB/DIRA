<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_attendance_report_files(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@dira.test')->firstOrFail();

        $this->actingAs($owner)
            ->get(route('admin.attendances.export-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($owner)
            ->get(route('admin.attendances.export-excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}
