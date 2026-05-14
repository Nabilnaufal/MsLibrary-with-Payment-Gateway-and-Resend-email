@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ Auth::user()->name ?? 'Member' }}!</h1>
        <p class="text-slate-500 mt-1">Berikut ringkasan peminjaman Anda</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-card>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <x-icon name="book" class="w-6 h-6 text-blue-600" />
                </div>
                <div>
                    <p class="text-sm text-slate-500">Peminjaman Saat ini </p>
                    <p class="text-2xl font-bold text-slate-900">{{ $currentCount }}</p>
                </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <x-icon name="check" class="w-6 h-6 text-emerald-600" />
                </div>
                <div>
                    <p class="text-sm text-slate-500">Telah Dikembalikan</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $returnedCount }}</p>
                </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <x-icon name="clock" class="w-6 h-6 text-amber-600" />
                </div>
                <div>
                    <p class="text-sm text-slate-500">Segera Tenggat</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $dueSoonCount }}</p>
                </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <x-icon name="calendar" class="w-6 h-6 text-red-600" />
                </div>
                <div>
                    <p class="text-sm text-slate-500">Terlambat</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $overdueCount }}</p>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Currently Borrowed Books -->
    <x-card class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Saat Ini Dipinjam</h2>
            <a href="{{ route('member.borrowed') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat
                Semua</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($currentBorrowings as $borrow)
                @foreach ($borrow->items as $item)
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <div class="flex gap-4">

                            <img src="{{ asset($item->book->cover) }}"
                                class="w-16 h-24 object-cover rounded-lg border border-slate-200">

                            <div class="flex-1 min-w-0">

                                <h3 class="text-sm font-semibold text-slate-900 truncate">
                                    {{ $item->book?->title }}
                                </h3>

                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $item->book?->author }}
                                </p>

                                <div class="mt-3">
                                    <p class="text-xs text-slate-500">
                                        Due:
                                        {{ \Carbon\Carbon::parse($borrow->due_date)->format('d M Y') }}
                                    </p>

                                    @php
                                        $daysLeft = today()->diffInDays($borrow->due_date, false);
                                    @endphp

                                    @if ($daysLeft <= 3)
                                        <x-badge type="warning" size="sm" class="mt-1">
                                            {{ $daysLeft }} days left
                                        </x-badge>
                                    @else
                                        <x-badge type="success" size="sm" class="mt-1">
                                            {{ $daysLeft }} days left
                                        </x-badge>
                                    @endif
                                </div>

                            </div>

                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </x-card>

    <!-- Quick Actions & Upcoming Due Dates -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Due Dates -->
        <x-card>
            <h2 class="text-lg font-semibold text-slate-900 mb-4">Tenggat Waktu Terdekat</h2>

            <div class="space-y-3">

                @foreach ($currentBorrowings as $borrow)
                    @foreach ($borrow->items as $item)
                        @php
                            $daysLeft = today()->diffInDays($borrow->due_date, false);
                        @endphp

                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">

                            <div class="flex items-center gap-3">

                                <img src="{{ asset($item->book?->cover) }}"
                                    class="w-12 h-16 object-cover rounded-lg border border-slate-200">

                                <div>
                                    <p class="text-sm font-medium text-slate-900">
                                        {{ $item->book?->title }}
                                    </p>

                                    <p class="text-xs text-slate-500">
                                        Due:
                                        {{ \Carbon\Carbon::parse($borrow->due_date)->format('d M Y') }}
                                    </p>
                                </div>

                            </div>

                            @if ($daysLeft <= 3)
                                <x-badge type="warning">
                                    {{ $daysLeft }} days
                                </x-badge>
                            @else
                                <x-badge type="success">
                                    {{ $daysLeft }} days
                                </x-badge>
                            @endif

                        </div>
                    @endforeach
                @endforeach

            </div>
        </x-card>

        <!-- Quick Links -->
        <x-card>
            <h2 class="text-lg font-semibold text-slate-900 mb-4">Akses Cepat</h2>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('member.borrowed') }}"
                    class="p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors group">
                    <x-icon name="book" class="w-6 h-6 text-blue-600 mb-2" />
                    <p class="text-sm font-medium text-slate-900">Borrowed Books</p>
                    <p class="text-xs text-slate-500">Lihat Buku Yang Telah Kamu Pinjam</p>
                </a>
                <a href="{{ route('member.history') }}"
                    class="p-4 bg-emerald-50 rounded-xl hover:bg-emerald-100 transition-colors group">
                    <x-icon name="clock" class="w-6 h-6 text-emerald-600 mb-2" />
                    <p class="text-sm font-medium text-slate-900">History</p>
                    <p class="text-xs text-slate-500">Lihat Histori peminjaman</p>
                </a>
                <a href="{{ route('member.card') }}"
                    class="p-4 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition-colors group">
                    <x-icon name="card" class="w-6 h-6 text-indigo-600 mb-2" />
                    <p class="text-sm font-medium text-slate-900">Member Card</p>
                    <p class="text-xs text-slate-500">Lihat Atau download</p>
                </a>
                <a href="{{ route('member.profile') }}"
                    class="p-4 bg-amber-50 rounded-xl hover:bg-amber-100 transition-colors group">
                    <x-icon name="user" class="w-6 h-6 text-amber-600 mb-2" />
                    <p class="text-sm font-medium text-slate-900">Profile</p>
                    <p class="text-xs text-slate-500">Edit profile mu</p>
                </a>
            </div>
        </x-card>
    </div>
@endsection
