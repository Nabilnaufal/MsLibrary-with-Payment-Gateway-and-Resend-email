<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class PlanController extends Controller
{
    public function index()
    {
        $Setting = Setting::first();

        return view('member.plan', compact('Setting'));
    }
}
