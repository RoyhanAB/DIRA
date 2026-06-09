<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_action_creates_audit_log(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@dira.test')->firstOrFail();
        $employee = Employee::whereHas('user', fn ($query) => $query->where('email', 'employee@dira.test'))->firstOrFail();

        $response = $this->actingAs($owner)->post(route('admin.employees.reset-password', $employee));

        $response->assertRedirect();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $owner->id,
            'action' => 'employee_password_reset',
            'auditable_type' => Employee::class,
            'auditable_id' => $employee->id,
        ]);
    }

    public function test_admin_can_view_audit_log_page(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@dira.test')->firstOrFail();

        $response = $this->actingAs($owner)->get(route('admin.audit-logs.index'));

        $response->assertOk();
        $response->assertSee('Audit Log');
    }
}
