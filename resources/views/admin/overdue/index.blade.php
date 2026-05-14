@extends('layouts.admin')

@section('title', 'Overdue Books')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Overdue Books</h1>
            <p class="text-slate-500 mt-1">Buku-buku Yang Telah Melewati Masa Peminjaman</p>
        </div>
        <div class="flex gap-3">

            <form action="{{ route('admin.overdue.remind-all') }}" method="POST">
                @csrf

                <x-button variant="outline" type="submit">
                    <x-icon name="mail" class="w-4 h-4" />
                    Send Reminders
                </x-button>
            </form>
        </div>
    </div>



    <!-- Overdue Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-card class="!p-4 border-l-4 border-l-amber-500">
            <p class="text-sm text-slate-500">Terlambat 1-7 Hari</p>
            <p class="text-2xl font-bold text-slate-900">{{ $overdue_1_7 }}</p>
        </x-card>
        <x-card class="!p-4 border-l-4 border-l-orange-500">
            <p class="text-sm text-slate-500">Terlambat 8-14 Hari</p>
            <p class="text-2xl font-bold text-slate-900">{{ $overdue_8_14 }}</p>
        </x-card>
        <x-card class="!p-4 border-l-4 border-l-red-500">
            <p class="text-sm text-slate-500">Terlambat 15+ Hari</p>
            <p class="text-2xl font-bold text-slate-900">{{ $overdue_15_plus }}</p>
        </x-card>
    </div>

    <!-- Overdue Table -->
    <x-table>
        <x-slot:head>
            <tr>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Member</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Buku</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Batas Tempo</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Lewat (Hari)
                </th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Denda</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Action</th>
            </tr>
        </x-slot:head>


        @foreach ($overdues as $overdue)
            <tr>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-sm font-semibold text-red-600">{{ substr($overdue->user->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ $overdue->user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $overdue->user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-slate-600">
                    @foreach ($overdue->items as $item)
                        <div>
                            ◉ {{ $item->book->title }}
                            ({{ $item->qty }}x)
                        </div>
                    @endforeach
                </td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $overdue->due_date->format('d-m-Y') }}</td>
                <td class="px-6 py-4">
                    @php
                        $days = (int) $overdue->due_date->diffInDays(now());
                    @endphp

                    @if ($days <= 7)
                        <x-badge type="warning">
                            {{ $days }} hari
                        </x-badge>
                    @elseif($days <= 14)
                        <x-badge type="danger">
                            {{ $days }} hari
                        </x-badge>
                    @else
                        <x-badge type="danger" class="bg-red-600 text-white border-red-600">
                            {{ $days }} hari
                        </x-badge>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm font-medium text-red-600">
                    Rp.{{ number_format($overdue->fine_amount, 0, ',', '.') }}</td>

                <td class="px-6 py-4">
                    <form action="{{ route('admin.overdue.remind', $overdue->id) }}" method="POST">
                        @csrf

                        <x-button size="sm" variant="outline" type="submit">
                            <x-icon name="mail" class="w-4 h-4" />
                            Remind
                        </x-button>
                    </form>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>
            <div class="px-6 py-4">
                {{ $overdues->links() }}
            </div>
        </x-slot:pagination>
    </x-table>
@endsection
