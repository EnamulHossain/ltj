<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $actorId = $request->query('user_id');
        $action = trim((string) $request->query('action', ''));
        $from = $request->query('from');
        $to = $request->query('to');

        $logs = AuditLog::with('user:id,name,email')
            ->when($actorId, fn ($query) => $query->where('user_id', $actorId))
            ->when($action !== '', fn ($query) => $query->where('action', $action))
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $actors = User::whereIn('id', AuditLog::whereNotNull('user_id')->distinct()->pluck('user_id'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $actions = AuditLog::query()->distinct()->orderBy('action')->pluck('action');

        return view('admin.audit_logs.index', compact('logs', 'actors', 'actions', 'actorId', 'action', 'from', 'to'));
    }
}
