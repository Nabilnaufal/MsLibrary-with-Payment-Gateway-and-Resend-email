<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // saat ini dipinjam
        $currentBorrowings = Borrowing::with('items.book')
            ->where('user_id', $user->id)
            ->where('status', 'borrowed')
            ->latest()
            ->get();

        // jumlah yang dipinjam saat ini
        $currentCount = $currentBorrowings->count();

        // jumlah pengembalian
        $returnedCount = Borrowing::where('user_id', $user->id)
            ->where('status', 'returned')
            ->count();

        // segera tenggat momen
        $dueSoonCount = $currentBorrowings
            ->filter(function ($item) {
                return Carbon::parse($item->due_date)->diffInDays(now(), false) >= -3;
            })
            ->count();

        // telat
        $overdueCount = $currentBorrowings
            ->filter(function ($item) {
                return Carbon::parse($item->due_date)->isPast();
            })
            ->count();

        return view('member.dashboard', compact(
            'currentBorrowings',
            'currentCount',
            'returnedCount',
            'dueSoonCount',
            'overdueCount'
        ));
    }
}
