<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class BookObserver
{
    public function created(Book $book)
    {
        ActivityLog::create([
            'action' => 'Added book',
            'description' => 'Buku '.$book->name.' Ditambahkan Ke Perpustakaan',
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'book',
            'color' => 'blue',
        ]);
    }

    public function updated(Book $book)
    {
        ActivityLog::create([
            'action' => 'Updated book',
            'description' => 'Buku '.$book->name.' Diperbaharui',
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'book',
            'color' => 'yellow',
        ]);
    }

    public function deleted(Book $book)
    {
        ActivityLog::create([
            'action' => 'Deleted book',
            'description' => 'Buku'.$book->name.' Telah Dihapus',
            'user_name' => Auth::user()->name ?? 'System',
            'type' => 'book',
            'color' => 'red',
        ]);
    }
}
