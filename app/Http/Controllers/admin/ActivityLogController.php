<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $action = (string) $request->input('action', '');
        $allowedActions = ['created', 'updated', 'deleted'];
        if (! in_array($action, $allowedActions, true)) {
            $action = '';
        }

        $module = trim((string) $request->input('module', ''));

        $query = ActivityLog::query()
            ->with(['user:id,name,email'])
            ->orderByDesc('id');

        if ($action !== '') {
            $query->where('action', $action);
        }

        if ($module !== '') {
            $query->where('subject_type', $module);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('subject_type', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $logs = $query->paginate($perPage)->withQueryString();

        $modules = ActivityLog::query()
            ->select('subject_type')
            ->whereNotNull('subject_type')
            ->where('subject_type', '!=', '')
            ->distinct()
            ->orderBy('subject_type')
            ->limit(200)
            ->pluck('subject_type');

        return view('admin.activity_logs.index', compact('logs', 'modules'));
    }
}
