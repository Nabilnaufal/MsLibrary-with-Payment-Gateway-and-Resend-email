<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Setting;

class BorrowedController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $borrowings = Borrowing::with('items.book')
            ->where('user_id', $user->id)
            ->where('status', 'borrowed')
            ->latest()
            ->get();

        $settings = Setting::first();

        $maxBooks = $settings?->max_books ?? 5;

        $currentBooks = $borrowings->sum(function ($borrow) {
            return $borrow->items->count();
        });

        return view('member.borrowed', compact(
            'borrowings',
            'maxBooks',
            'currentBooks'
        ));
    }
}
