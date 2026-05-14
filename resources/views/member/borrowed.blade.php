@extends('layouts.app')

@section('title', 'Borrowed Books')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Borrowed Books</h1>
        <p class="text-slate-500 mt-1">Buku-Buku Yang Telah Kamu Pinjam</p>
    </div>

    <!-- Info Banner -->
    <x-alert type="info" class="mb-6" :dismissible="false">
        Kamu Dapat Meminjam s/d <strong>{{ $maxBooks }} buku</strong> Sekaligus.
        Sekarang sedang dipinjam <strong>{{ $currentBooks }} buku</strong>.
    </x-alert>

    <!-- Borrowed Books List -->
    <div class="space-y-4">

        @foreach ($borrowings as $borrow)
            @foreach ($borrow->items as $item)
                <x-card>
                    <div class="flex flex-col sm:flex-row gap-4">

                        <!-- Cover -->
                        <img src="{{ asset($item->book?->cover) }}"
                            class="w-24 h-36 object-cover rounded-xl border border-slate-200 flex-shrink-0 mx-auto sm:mx-0">

                        <!-- Detail -->
                        <div class="flex-1">

                            @php
                                $daysLeft = today()->diffInDays($borrow->due_date, false);
                            @endphp

                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">

                                <div>
                                    <h3 class="text-lg font-semibold text-slate-900">
                                        {{ $item->book?->title }}
                                    </h3>

                                    <p class="text-sm text-slate-500">
                                        by {{ $item->book?->author }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1 font-mono">
                                        ISBN: {{ $item->book?->isbn }}
                                    </p>
                                </div>

                                @if ($daysLeft <= 3)
                                    <x-badge type="warning" size="lg" dot>
                                        Due Soon
                                    </x-badge>
                                @else
                                    <x-badge type="success" size="lg" dot>
                                        Active
                                    </x-badge>
                                @endif

                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-100">

                                <div>
                                    <p class="text-xs text-slate-500 uppercase tracking-wider">
                                        Borrowed On
                                    </p>

                                    <p class="text-sm font-medium text-slate-900 mt-1">
                                        {{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500 uppercase tracking-wider">
                                        Due Date
                                    </p>

                                    <p class="text-sm font-medium text-slate-900 mt-1">
                                        {{ \Carbon\Carbon::parse($borrow->due_date)->format('d M Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500 uppercase tracking-wider">
                                        Days Left
                                    </p>

                                    <p
                                        class="text-sm font-medium {{ $daysLeft <= 3 ? 'text-amber-600' : 'text-emerald-600' }} mt-1">
                                        {{ $daysLeft }} days
                                    </p>
                                </div>

                            </div>

                        </div>
                    </div>
                </x-card>
            @endforeach
        @endforeach
    </div>

    @if ($borrowings->isEmpty())
        <x-card class="text-center py-12">
            <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <x-icon name="book" class="w-8 h-8 text-slate-400" />
            </div>
            <h3 class="text-lg font-semibold text-slate-900">No books borrowed</h3>
            <p class="text-sm text-slate-500 mt-1">You don&apos;t have any books checked out at the moment.</p>
        </x-card>
    @endif
@endsection
