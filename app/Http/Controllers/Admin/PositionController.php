<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(): View
    {
        return view('admin.positions.index', ['positions' => Position::withCount('employees')->latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.positions.form', ['position' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Position::create($request->validate(['name' => ['required', 'max:255'], 'description' => ['nullable']]));

        return redirect()->route('admin.positions.index')->with('success', 'Jabatan berhasil dibuat.');
    }

    public function edit(Position $position): View
    {
        return view('admin.positions.form', compact('position'));
    }

    public function update(Request $request, Position $position): RedirectResponse
    {
        $position->update($request->validate(['name' => ['required', 'max:255'], 'description' => ['nullable']]));

        return redirect()->route('admin.positions.index')->with('success', 'Jabatan diperbarui.');
    }

    public function destroy(Position $position): RedirectResponse
    {
        $position->delete();

        return back()->with('success', 'Jabatan dihapus.');
    }
}
