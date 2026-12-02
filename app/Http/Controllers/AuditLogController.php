<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with(['user', 'tenant'])->latest('id');

        if ($request->filled('action')) {
            $query->where('action', 'like', $request->input('action') . '%');
        }

        if ($request->filled('user')) {
            $name = $request->input('user');
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', '%' . $name . '%'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }

        $logs = $query->paginate(25)->withQueryString();

        $groups = AuditLog::select('action')->distinct()->pluck('action')
            ->map(fn ($a) => explode('.', $a)[0])->unique()->sort()->values();

        return view('audit.index', compact('logs', 'groups'));
    }
}