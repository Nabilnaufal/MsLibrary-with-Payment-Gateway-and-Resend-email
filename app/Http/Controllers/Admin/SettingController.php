<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        $setting->update([
            'library_name' => $request->library_name,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'address' => $request->address,

            'borrow_duration' => $request->borrow_duration,
            'max_books' => $request->max_books,

            'fine_per_day' => $request->fine_per_day,
            'max_fine' => $request->max_fine,

            'auto_suspend' => $request->has('auto_suspend'),
        ]);

        return back()->with('success', 'Settings updated successfully.');
    }
}
