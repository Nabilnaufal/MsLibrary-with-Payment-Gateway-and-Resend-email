<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingItem;
use App\Models\ReturnItem;
use App\Models\ReturnTransaction;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Borrowing::with([
            'user',
            'items.book',
        ]);

        // fitur serach
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('items.book', function ($bookQuery) use ($search) {
                        $bookQuery->where('title', 'like', '%'.$search.'%');
                    });
            });
        }
        // filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // filter tanggal
        if ($request->filled('date')) {
            $query->where('borrow_date', $request->date);
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $users = User::where('role', 'member')->get();
        $allBooks = Book::all();

        return view('admin.borrowings.create', compact('users', 'allBooks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',

            'borrow_date' => 'required|date',

            'books' => 'required|array|min:1',

            'books.*.id' => 'required|exists:books,id',

            'books.*.qty' => 'required|integer|min:1',
        ]);

        // cek member
        $member = User::findOrFail($request->user_id);

        if ($member->status === 'suspended') {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Member sedang disuspend dan tidak bisa meminjam buku.'
                );
        }

        // ambil setting aplikasi
        $settings = Setting::first();

        if (! $settings) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pengaturan aplikasi belum tersedia.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CEK LIMIT PEMINJAMAN BERDASARKAN TIPE USER
        |--------------------------------------------------------------------------
        |
        | Jika member VIP, maksimal pinjam 10 buku.
        | Jika member Free, maksimal pinjam mengikuti settings->max_books.
        |
        */

        $maxBooks = $member->tipe === 'vip' ? 10 : $settings->max_books;

        // total buku aktif yang sedang dipinjam member
        $currentBorrowedBooks = BorrowingItem::whereHas('borrowing', function ($q) use ($member) {

            $q->where('user_id', $member->id)
                ->where('status', 'borrowed');

        })->sum('qty');

        // total buku baru yang ingin dipinjam
        $newBooks = collect($request->books)->sum('qty');

        // total keseluruhan buku setelah peminjaman baru
        $totalBooks = $currentBorrowedBooks + $newBooks;

        // cek apakah melewati limit
        if ($totalBooks > $maxBooks) {

            $remaining = max(
                $maxBooks - $currentBorrowedBooks,
                0
            );

            $planName = $member->tipe === 'vip' ? 'VIP' : 'Free';

            return back()
                ->withInput()
                ->with(
                    'error',
                    "Member {$planName} hanya bisa meminjam maksimal {$maxBooks} buku. Saat ini hanya bisa meminjam {$remaining} buku lagi."
                );
        }

        DB::beginTransaction();

        try {

            $borrowDate = Carbon::parse($request->borrow_date);

            $dueDate = $borrowDate
                ->copy()
                ->addDays($settings->borrow_duration);

            // CREATE BORROWING
            $transactionCode = 'TRX-'.now()->format('Ymd').'-'.rand(1000, 9999);

            $borrowing = Borrowing::create([
                'transaction_code' => $transactionCode,

                'user_id' => $request->user_id,

                'borrow_date' => $borrowDate,

                'due_date' => $dueDate,

                'notes' => $request->notes,

                'status' => 'borrowed',
            ]);

            // SAVE BOOKS
            foreach ($request->books as $item) {

                $book = Book::findOrFail($item['id']);

                // CHECK STOCK
                if ($item['qty'] > $book->available) {

                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->with('error', "Stock buku {$book->title} tidak mencukupi.");
                }

                // CREATE BORROWING ITEM
                BorrowingItem::create([
                    'borrowing_id' => $borrowing->id,

                    'book_id' => $book->id,

                    'qty' => $item['qty'],
                ]);

                // REDUCE AVAILABLE STOCK
                $book->decrement('available', $item['qty']);
            }

            DB::commit();

            return redirect()
                ->route('admin.borrowings.index')
                ->with('success', 'Peminjaman Berhasil Dibuat.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $borrowing = Borrowing::with([
            'user',
            'items.book',
        ])->findOrFail($id);

        return view('admin.borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function returnBook(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'condition' => 'required|in:good,damaged,lost',
        ]);

        DB::beginTransaction();

        try {

            $borrowing = Borrowing::with('items.book')
                ->findOrFail($request->borrowing_id);

            // CREATE RETURN TRANSACTION

            $return = ReturnTransaction::create([
                'borrowing_id' => $borrowing->id,
                'return_date' => now(),
                'notes' => $request->notes,
            ]);

            // RETURN ITEMS

            foreach ($borrowing->items as $item) {

                ReturnItem::create([

                    'return_transaction_id' => $return->id,

                    'book_id' => $item->book_id,

                    'qty' => $item->qty,

                    'condition' => $request->condition,

                    'notes' => $request->notes,
                ]);

                // RETURN STOCK

                if ($request->condition != 'lost') {

                    $item->book->increment('available', $item->qty);
                }
            }

            // UPDATE BORROW STATUS
            $borrowing->update([
                'status' => 'returned',
            ]);

            DB::commit();

            return back()->with(
                'success',
                'Buku Berhasil Dikembalikan.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}
