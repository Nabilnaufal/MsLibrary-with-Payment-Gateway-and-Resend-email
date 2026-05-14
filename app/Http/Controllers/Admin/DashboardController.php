<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingItem;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /* menghitung memeber aktif */
        $active_members = User::where('role', 'member')->where('status', 'active')->count();

        // menghitung total buku
        $total_books = Book::all()->count();

        $query = Borrowing::with([
            'user',
            'items.book',
        ]);

        // buku sedang dipinjam kalau ini
        $borrowed_books = BorrowingItem::whereHas('borrowing', function ($query) {
            $query->where('status', 'borrowed');
        })->sum('qty');

        // tabel buku dipinjam
        $borrowings = $query->latest()->paginate(10)->withQueryString();

        // buku telat
        $overdue_books = BorrowingItem::whereHas('borrowing', function ($query) {
            $query->where('status', 'borrowed')
                ->whereDate('due_date', '<', Carbon::today());
        })->sum('qty');

        return view('admin.dashboard', compact('active_members', 'total_books', 'borrowings', 'borrowed_books', 'overdue_books'));
    }
}
