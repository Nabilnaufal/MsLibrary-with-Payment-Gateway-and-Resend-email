<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OverdueReminderMail;
use App\Models\Borrowing;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class OverdueController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Ambil setting
        $settings = Setting::first();

        // Ambil semua overdue borrowing
        $overdues = Borrowing::with(['user', 'items.book'])
            ->where('status', 'borrowed')
            ->whereDate('due_date', '<', $today)
            ->latest()
            ->paginate(10);

        // Hitung denda tiap borrowing
        foreach ($overdues as $borrow) {

            $daysLate = $borrow->due_date->diffInDays($today);

            // total qty buku dalam transaksi
            $totalBooks = $borrow->items->sum('qty');

            // fine per day dari settings
            $fine = $daysLate * $settings->fine_per_day * $totalBooks;

            // max fine dari settings
            if ($settings->max_fine && $fine > $settings->max_fine) {
                $fine = $settings->max_fine;
            }

            // inject data sementara
            $borrow->days_late = $daysLate;
            $borrow->fine_amount = $fine;
        }

        // Statistik
        $overdue_1_7 = $overdues->filter(function ($borrow) {
            return $borrow->days_late >= 1 && $borrow->days_late <= 7;
        })->count();

        $overdue_8_14 = $overdues->filter(function ($borrow) {
            return $borrow->days_late >= 8 && $borrow->days_late <= 14;
        })->count();

        $overdue_15_plus = $overdues->filter(function ($borrow) {
            return $borrow->days_late >= 15;
        })->count();

        return view('admin.overdue.index', compact(
            'overdues',
            'overdue_1_7',
            'overdue_8_14',
            'overdue_15_plus'
        ));
    }

    // kirim ke satu email terpilih
    public function sendReminder(Borrowing $borrowing)
    {
        Mail::to($borrowing->user->email)
            ->send(new OverdueReminderMail($borrowing));

        return back()->with(
            'success',
            'Reminder Berhasil Dikirim Ke Member.'
        );
    }

    // kirim ke semua email yang telat
    public function sendAllReminders()
    {
        $today = Carbon::today();

        $overdues = Borrowing::with(['user', 'items.book'])
            ->where('status', 'borrowed')
            ->whereDate('due_date', '<', $today)
            ->get();

        foreach ($overdues as $borrow) {

            Mail::to($borrow->user->email)
                ->send(new OverdueReminderMail($borrow));
        }

        return back()->with(
            'success',
            'Semua Reminder Berhasil Terkirim.'
        );
    }
}
