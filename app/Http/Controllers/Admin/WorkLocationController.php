<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkLocationController extends Controller
{
    public function index(): View
    {
        return view('admin.work-locations.index', ['locations' => WorkLocation::latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.work-locations.form', ['location' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        WorkLocation::create($this->validated($request));

        return redirect()->route('admin.work-locations.index')->with('success', 'Lokasi kerja berhasil dibuat.');
    }

    public function edit(WorkLocation $workLocation): View
    {
        return view('admin.work-locations.form', ['location' => $workLocation]);
    }

    public function update(Request $request, WorkLocation $workLocation): RedirectResponse
    {
        $workLocation->update($this->validated($request));

        return redirect()->route('admin.work-locations.index')->with('success', 'Lokasi kerja diperbarui.');
    }

    public function destroy(WorkLocation $workLocation): RedirectResponse
    {
        $workLocation->delete();

        return back()->with('success', 'Lokasi kerja dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'max:255'],
            'address' => ['nullable'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius' => ['required', 'integer', 'min:10'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => false];
    }
}
