<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Display a listing of the audit logs.
     */
    public function index(Request $request)
    {
        // Only admins can view audit logs
        abort_unless(auth()->user()?->isAdmin(), 403);
        
        $query = AuditLog::with('user')->latest();
        
        // Filter by entity type
        if ($request->entity_type) {
            $query->where('entity_type', $request->entity_type);
        }
        
        // Filter by action
        if ($request->action) {
            $query->where('action', $request->action);
        }
        
        // Filter by date range
        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $logs = $query->paginate(25);
        
        return view('audit-logs.index', compact('logs'));
    }

    /**
     * Display the specified audit log.
     */
    public function show(AuditLog $auditLog)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        
        return view('audit-logs.show', compact('auditLog'));
    }
}
