<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::with(['user', 'department', 'position', 'shift'])
            ->when($request->search, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->where('employee_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            }))
            ->when($request->department_id, fn ($query, $value) => $query->where('department_id', $value))
            ->when($request->position_id, fn ($query, $value) => $query->where('position_id', $value))
            ->when($request->status, fn ($query, $value) => $query->where('status', $value))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
            'positions' => Position::orderBy('name')->get(),
            'summary' => [
                'total' => Employee::count(),
                'active' => Employee::where('status', 'active')->count(),
                'inactive' => Employee::where('status', 'inactive')->count(),
                'without_shift' => Employee::whereNull('shift_id')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.employees.form', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => 'employee',
                'password' => Hash::make($validated['password'] ?? 'password'),
            ]);

            $user->employee()->create($this->employeePayload($validated));
        });

        return redirect()->route('admin.employees.index')->with('success', 'Karyawan berhasil dibuat.');
    }

    public function show(Employee $employee): View
    {
        $employee->load(['user', 'department', 'position', 'shift']);

        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.form', $this->formData($employee->load('user')));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $this->validated($request, $employee);

        DB::transaction(function () use ($validated, $employee): void {
            $userPayload = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (! empty($validated['password'])) {
                $userPayload['password'] = Hash::make($validated['password']);
            }

            $employee->user->update($userPayload);

            $employee->update($this->employeePayload($validated));
        });

        return redirect()->route('admin.employees.index')->with('success', 'Data karyawan diperbarui.');
    }

    public function destroy(Request $request, Employee $employee): RedirectResponse
    {
        $employee->update(['status' => 'inactive']);
        Audit::log($request, 'employee_deactivated', 'Menonaktifkan akun karyawan '.$employee->user->name.'.', $employee);

        return back()->with('success', 'Karyawan dinonaktifkan.');
    }

    public function resetPassword(Request $request, Employee $employee): RedirectResponse
    {
        $employee->user->update(['password' => Hash::make('password')]);
        Audit::log($request, 'employee_password_reset', 'Mereset password karyawan '.$employee->user->name.' ke password default.', $employee);

        return back()->with('success', 'Password direset ke: password');
    }

    private function validated(Request $request, ?Employee $employee = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.($employee?->user_id ?? 'NULL')],
            'password' => [$employee ? 'nullable' : 'required', 'string', 'min:8'],
            'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code,'.($employee?->id ?? 'NULL')],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'join_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'gender' => ['nullable', 'in:male,female'],
            'birth_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    private function employeePayload(array $validated): array
    {
        return collect($validated)->only([
            'employee_code', 'phone', 'department_id', 'position_id', 'shift_id', 'join_date', 'address', 'gender', 'birth_date', 'status',
        ])->all();
    }

    private function formData(?Employee $employee = null): array
    {
        return [
            'employee' => $employee,
            'departments' => Department::orderBy('name')->get(),
            'positions' => Position::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
        ];
    }
}
