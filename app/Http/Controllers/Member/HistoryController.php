<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;

class HistoryController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $histories = Borrowing::with('items.book')
            ->where('user_id', $user->id)
            ->whereIn('status', ['returned', 'overdue'])
            ->latest()
            ->paginate(10);

        // statistik
        $totalBorrowed = Borrowing::where('user_id', $user->id)->count();

        $returnedOnTime = Borrowing::where('user_id', $user->id)
            ->where('status', 'returned')
            ->count();

        $returnedLate = Borrowing::where('user_id', $user->id)
            ->where('status', 'overdue')
            ->count();

        return view('member.history', compact(
            'histories',
            'totalBorrowed',
            'returnedOnTime',
            'returnedLate'
        ));
    }
}
