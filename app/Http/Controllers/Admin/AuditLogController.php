<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        // Check if user is superadmin
        $user = Auth::user();
        $allowedTypes = ['super admin', 'super_admin', 'superadmin'];
        if (!in_array(strtolower($user->user_type ?? ''), $allowedTypes) && !in_array(strtolower($user->role ?? ''), $allowedTypes)) {
            abort(403, 'Unauthorized');
        }

        $query = AuditLog::with('user');

        // Apply date filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Apply role filter
        if ($request->filled('role') && $request->role !== 'ROLE') {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', $request->role);
            });
        }

        $auditLogs = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.auditlogs.index', compact('auditLogs'));
    }
}