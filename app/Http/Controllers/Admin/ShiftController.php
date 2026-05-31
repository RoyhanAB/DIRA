<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    public function index(): View
    {
        return view('admin.shifts.index', ['shifts' => Shift::latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.shifts.form', ['shift' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Shift::create($this->validated($request));

        return redirect()->route('admin.shifts.index')->with('success', 'Shift berhasil dibuat.');
    }

    public function edit(Shift $shift): View
    {
        return view('admin.shifts.form', compact('shift'));
    }

    public function update(Request $request, Shift $shift): RedirectResponse
    {
        $shift->update($this->validated($request));

        return redirect()->route('admin.shifts.index')->with('success', 'Shift diperbarui.');
    }

    public function destroy(Shift $shift): RedirectResponse
    {
        $shift->delete();

        return back()->with('success', 'Shift dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'late_tolerance_minutes' => ['required', 'integer', 'min:0'],
            'checkout_tolerance_minutes' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => false];
    }
}
