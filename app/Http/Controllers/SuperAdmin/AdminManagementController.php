<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminManagementController extends Controller
{
    public function toggleStatus(User $user)
    {
        if ($user->role === 'superadmin') {
            return back()->with('error', 'Super Admin cannot be modified.');
        }

        $user->status = $user->status === 'active'
            ? 'suspended'
            : 'active';

        $user->save();

        return back()->with('success', 'Status Admin Berhasil Diperbarui');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'superadmin') {
            return back()->with('error', 'Super Admin cannot be deleted.');
        }

        $user->delete();

        return back()->with('success', 'Admin deleted successfully.');
    }
}
