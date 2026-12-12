<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::query()->with('user')->latest();

        if ($event = $request->input('event')) {
            $query->where('event', $event);
        }
        if ($userId = $request->input('user')) {
            $query->where('user_id', $userId);
        }

        return view('admin.audit.index', [
            'logs' => $query->paginate(50)->withQueryString(),
            'events' => AuditLog::query()->distinct()->pluck('event')->sort()->values(),
            'users' => User::query()->orderBy('name')->get(),
        ]);
    }
}
