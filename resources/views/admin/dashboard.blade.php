@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Welcome back, Admin {{ Auth::user()->name ?? 'Admin' }} :)</h1>
        <p class="text-slate-500 mt-1">Ini Rangkuman Perpustakaan Hari ini</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-stat-card title="Total Buku" value="{{ $total_books }}" icon="book" color="blue" />
        <x-stat-card title="Member Aktif" value="{{ $active_members }}" icon="users" color="green" />
        <x-stat-card title="Buku Dipinjam" value="{{ $borrowed_books }}" icon="exchange" color="yellow" />
        <x-stat-card title="Terlambat Dikembalikan" value="{{ $overdue_books }}" icon="clock" color="red" />
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Borrowings -->
        <div class="lg:col-span-2">
            <x-card>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-slate-900">Peminjaman Terbaru</h2>
                    <a href="{{ route('admin.borrowings.index') }}"
                        class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat Semua</a>
                </div>

                <div class="overflow-x-auto -mx-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Member</th>
                                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Buku</th>
                                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Jatuh Tempo</th>
                                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">

                            @foreach ($borrowings as $borrow)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span
                                                    class="text-xs font-semibold text-blue-600">{{ substr($borrow->user->name, 0, 1) }}</span>
                                            </div>
                                            <span
                                                class="text-sm font-medium text-slate-900">{{ $borrow->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        @foreach ($borrow->items as $item)
                                            <div>
                                                ◉ {{ $item->book->title }}
                                                ({{ $item->qty }}x)
                                            </div>
                                        @endforeach

                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        {{ $borrow->due_date->format('d - m - Y') }}</td>
                                    <td class="px-6 py-4">
                                        @if ($borrow->status === 'borrowed')
                                            <x-badge type="info" dot>
                                                Dipinjam
                                            </x-badge>
                                        @elseif($borrow->status === 'returned')
                                            <x-badge type="success" dot>
                                                Dikembalikan
                                            </x-badge>
                                        @else
                                            <x-badge type="danger" dot>
                                                Overdue
                                            </x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Quick Actions & Stats -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <a href="{{ route('admin.books.create') }}"
                        class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                        <div
                            class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                            <x-icon name="plus" class="w-5 h-5 text-blue-600" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-900">Add New Book</p>
                            <p class="text-xs text-slate-500">Tambahkan Buku Baru</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.borrowings.create') }}"
                        class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                        <div
                            class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center group-hover:bg-amber-200 transition-colors">
                            <x-icon name="exchange" class="w-5 h-5 text-amber-600" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-900">Issue Book</p>
                            <p class="text-xs text-slate-500">Proses Peminjaman</p>
                        </div>
                    </a>
                </div>
            </x-card>

            <!-- Overdue Alert -->
            <x-card class="bg-red-50 border-red-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <x-icon name="clock" class="w-6 h-6 text-red-600" />
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-red-900">Peringatkan Buku Yang Terlambat</h3>
                        <p class="text-sm text-red-700 mt-1">23 Terlambat Dan Harus Diperhatikan</p>
                        <a href="{{ route('admin.overdue.index') }}"
                            class="inline-flex items-center gap-1 text-sm font-medium text-red-700 hover:text-red-800 mt-2">
                            Lihat Buku Yang Terlambat
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
