@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-blue-100 flex items-center justify-center">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8m-18 8h18V8H3v8z" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-slate-900">
            Verify your email
        </h1>

        <p class="text-slate-500 mt-2 leading-relaxed">
            Kami telah mengirim link verifikasi ke email kamu.
            Silakan cek inbox lalu klik link tersebut untuk mengaktifkan akun.
        </p>
    </div>

    <!-- Success Alert -->
    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            Link verifikasi baru berhasil dikirim ke email kamu.
        </div>
    @endif

    <!-- Info Box -->
    <div class="mb-6 rounded-2xl bg-slate-50 border border-slate-200 p-4">
        <div class="flex gap-3">
            <div class="mt-0.5">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z" />
                </svg>
            </div>

            <div class="text-sm text-slate-600 leading-relaxed">
                Jika email tidak ditemukan, cek folder <span class="font-medium">Spam</span> atau
                <span class="font-medium">Promotions</span>.
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-button type="submit" class="w-full" size="lg">
                Kirim Ulang Email Verifikasi
            </x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-button type="submit" variant="outline" class="w-full">
                Keluar
            </x-button>
        </form>
    </div>
@endsection
