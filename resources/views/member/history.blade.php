@extends('layouts.app')

@section('title', 'Borrowing History')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Borrowing History</h1>
            <p class="text-slate-500 mt-1">Peminjaman buku mu yang telah selesai</p>
        </div>

    </div>

    <!-- History Table -->
    <x-table>
        <x-slot:head>
            <tr>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Buku</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Dipinjam</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Dikembalikan
                </th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Status</th>
            </tr>
        </x-slot:head>


        @foreach ($histories as $history)
            @foreach ($history->items as $item)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">

                            <img src="{{ asset($item->book?->cover) }}"
                                class="w-10 h-14 object-cover rounded-lg border border-slate-200 flex-shrink-0">

                            <div>
                                <p class="text-sm font-medium text-slate-900">
                                    {{ $item->book?->title }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    {{ $item->book?->author }}
                                </p>
                            </div>

                        </div>
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ \Carbon\Carbon::parse($history->borrow_date)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ \Carbon\Carbon::parse($history->returned_date)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">

                        @if ($history->status === 'returned')
                            <x-badge type="success">
                                Dikembalikan
                            </x-badge>
                        @else
                            <x-badge type="warning">
                                Terlambat Dikembalikan
                            </x-badge>
                        @endif

                    </td>
                </tr>
            @endforeach
        @endforeach

        <x-slot:pagination>
            <div class="px-6 py-4">
                {{ $histories->links() }}
            </div>
        </x-slot:pagination>
    </x-table>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
        <x-card class="text-center">
            <p class="text-3xl font-bold text-slate-900">{{ $totalBorrowed }}</p>
            <p class="text-sm text-slate-500 mt-1">Total Buku Dipinjam</p>
        </x-card>
        <x-card class="text-center">
            <p class="text-3xl font-bold text-emerald-600">{{ $returnedOnTime }}</p>
            <p class="text-sm text-slate-500 mt-1">Dikembalikan tepat waktu</p>
        </x-card>
        <x-card class="text-center">
            <p class="text-3xl font-bold text-amber-600">{{ $returnedLate }}</p>
            <p class="text-sm text-slate-500 mt-1">Pengembalian telat</p>
        </x-card>
    </div>
@endsection
