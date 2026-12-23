<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'aksi']);

        $logs = ActivityLog::with('user')
            ->when($filters['aksi'] ?? null, fn ($q, $v) => $q->where('aksi', 'like', "{$v}%"))
            ->when($filters['q'] ?? null, fn ($q, $v) => $q->where('deskripsi', 'like', "%{$v}%"))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('logs.index', ['logs' => $logs, 'filters' => $filters]);
    }
}
