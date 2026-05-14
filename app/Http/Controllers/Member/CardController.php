<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Spatie\Browsershot\Browsershot;

class CardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $settings = Setting::first();

        $maxBooks = $user->tipe === 'vip'
            ? 10
            : ($settings->max_books ?? 0);

        return view('member.card', compact('user', 'maxBooks'));
    }

    public function download()
    {
        $user = auth()->user();

        $html = view('member.card', compact('user'))->render();

        $path = storage_path('app/public/membership-card.pdf');

        Browsershot::html($html)
            ->format('A4')
            ->margins(0, 0, 0, 0)
            ->showBackgorund()
            ->save($path);

        return response()->download($path);
    }
}
