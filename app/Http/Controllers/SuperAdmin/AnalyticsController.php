<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class AnalyticsController extends Controller
{
    public function index()
    {
        $activities = ActivityLog::latest()->get();

        return view('admin.activity.index', compact('activities'));
    }
}
