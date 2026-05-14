<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class BorrowingObserver
{
    public function created(Borrowing $borrowing)
    {
        ActivityLog::create([
            'action' => 'New borrowing',
            'description' => $borrowing->customer_name.' Meminjam Buku',
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'borrowing',
            'color' => 'green',
        ]);
    }

    public function updated(Borrowing $borrowing)
    {
        ActivityLog::create([
            'action' => 'Borrowing updated',
            'description' => 'Status Pinjaman '.$borrowing->customer_name.' Diperbaharui',
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'borrowing',
            'color' => 'amber',
        ]);
    }

    public function deleted(Borrowing $borrowing)
    {
        ActivityLog::create([
            'action' => 'Borrowing deleted',
            'description' => 'Peminjaman '.$borrowing->customer_name.' Dihapus',
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'borrowing',
            'color' => 'red',
        ]);
    }
}
