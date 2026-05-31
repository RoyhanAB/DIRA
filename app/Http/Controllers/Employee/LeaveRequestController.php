<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        return view('employee.leave-requests.index', [
            'requests' => LeaveRequest::where('user_id', $request->user()->id)->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('employee.leave-requests.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:permission,sick,leave'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['attachment'] = $request->file('attachment')?->store('leave-requests', 'public');

        LeaveRequest::create($validated);

        return redirect()->route('employee.leave-requests.index')->with('success', 'Pengajuan dikirim.');
    }
}
