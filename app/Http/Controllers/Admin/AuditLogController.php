<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $logs = AuditLog::with('user')
            ->when($request->action, fn ($query, $value) => $query->where('action', $value))
            ->when($request->user_id, fn ($query, $value) => $query->where('user_id', $value))
            ->when($request->search, fn ($query, $value) => $query->where('summary', 'like', "%{$value}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'actions' => AuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
            'users' => User::whereIn('role', ['owner', 'admin'])->orderBy('name')->get(),
            'summary' => [
                'total' => AuditLog::count(),
                'today' => AuditLog::whereDate('created_at', now()->toDateString())->count(),
                'actors' => AuditLog::whereNotNull('user_id')->distinct('user_id')->count('user_id'),
            ],
        ]);
    }
}
