<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Admin;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $adminId = $request->integer('admin') ?: null;
        $search = $request->string('search')->toString();

        $activities = ActivityLog::query()
            ->with(['admin', 'subject'])
            ->when($adminId, fn ($query) => $query->where('admin_id', $adminId))
            ->when($search, fn ($query) => $query->where('description', 'like', '%'.$search.'%'))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.activities.index', [
            'activities' => $activities,
            'admins' => Admin::query()->orderBy('name')->get(),
            'adminId' => $adminId,
            'search' => $search,
        ]);
    }
}
