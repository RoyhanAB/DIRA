<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        return view('admin.departments.index', ['departments' => Department::withCount('employees')->latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.departments.form', ['department' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Department::create($request->validate(['name' => ['required', 'max:255'], 'description' => ['nullable']]));

        return redirect()->route('admin.departments.index')->with('success', 'Divisi berhasil dibuat.');
    }

    public function edit(Department $department): View
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($request->validate(['name' => ['required', 'max:255'], 'description' => ['nullable']]));

        return redirect()->route('admin.departments.index')->with('success', 'Divisi diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return back()->with('success', 'Divisi dihapus.');
    }
}
