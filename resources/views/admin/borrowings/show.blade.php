@extends('layouts.admin')

@section('title', 'Borrowing Details')

@section('content')

    <!-- HEADER -->
    <div class="mb-8">

        <a href="{{ route('admin.borrowings.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors mb-4">

            <x-icon name="arrow-left" class="w-4 h-4" />

            Back to Borrowings

        </a>

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>

                <h1 class="text-2xl font-bold text-slate-900">
                    Borrowing Details
                </h1>

                <p class="text-slate-500 mt-1">
                    Detail transaksi peminjaman buku
                </p>

            </div>

            <div class="flex items-center gap-3">

                @if ($borrowing->status === 'borrowed')
                    <x-badge type="info" dot>
                        Dipinjam
                    </x-badge>
                @elseif ($borrowing->status === 'returned')
                    <x-badge type="success" dot>
                        Dikembalikan
                    </x-badge>
                @else
                    <x-badge type="danger" dot>
                        Overdue
                    </x-badge>
                @endif

            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- LEFT -->
        <div class="xl:col-span-2 space-y-6">

            <!-- TRANSACTION INFO -->
            <x-card>

                <div class="flex items-center justify-between mb-6">

                    <div>

                        <h2 class="text-lg font-semibold text-slate-900">
                            Transaction Information
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Informasi transaksi peminjaman
                        </p>

                    </div>

                    <div class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-mono font-semibold text-slate-700">

                        {{ $borrowing->transaction_code }}

                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>

                        <p class="text-sm text-slate-500">
                            Borrow Date
                        </p>

                        <p class="text-sm font-semibold text-slate-900 mt-1">
                            {{ $borrowing->borrow_date->format('d F Y') }}
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Due Date
                        </p>

                        <p class="text-sm font-semibold text-slate-900 mt-1">
                            {{ $borrowing->due_date->format('d F Y') }}
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Created At
                        </p>

                        <p class="text-sm font-semibold text-slate-900 mt-1">
                            {{ $borrowing->created_at->format('d F Y H:i') }}
                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Total Books
                        </p>

                        <p class="text-sm font-semibold text-slate-900 mt-1">
                            {{ $borrowing->items->count() }} Buku
                        </p>

                    </div>

                </div>

                @if ($borrowing->notes)
                    <div class="mt-6 pt-6 border-t border-slate-200">

                        <p class="text-sm text-slate-500 mb-2">
                            Notes
                        </p>

                        <div class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">

                            {{ $borrowing->notes }}

                        </div>

                    </div>
                @endif

            </x-card>

            <!-- BOOKS -->
            <x-card>

                <div class="mb-6">

                    <h2 class="text-lg font-semibold text-slate-900">
                        Borrowed Books
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Daftar buku yang dipinjam
                    </p>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead>

                            <tr class="border-b border-slate-200">

                                <th class="text-left text-xs font-semibold text-slate-500 uppercase py-3">
                                    Book
                                </th>

                                <th class="text-left text-xs font-semibold text-slate-500 uppercase py-3">
                                    Author
                                </th>

                                <th class="text-left text-xs font-semibold text-slate-500 uppercase py-3">
                                    Qty
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($borrowing->items as $item)
                                <tr class="border-b border-slate-100">

                                    <!-- BOOK -->
                                    <td class="py-4">

                                        <div class="flex items-center gap-4">

                                            <img src="{{ asset($item->book->cover) }}"
                                                class="w-14 h-20 rounded-xl object-cover border border-slate-200">

                                            <div>

                                                <h3 class="text-sm font-semibold text-slate-900">
                                                    {{ $item->book->title }}
                                                </h3>

                                                <p class="text-xs text-slate-500 mt-1">
                                                    ISBN:
                                                    {{ $item->book->isbn }}
                                                </p>

                                            </div>

                                        </div>

                                    </td>

                                    <!-- AUTHOR -->
                                    <td class="py-4 text-sm text-slate-600">

                                        {{ $item->book->author }}

                                    </td>

                                    <!-- QTY -->
                                    <td class="py-4">

                                        <span
                                            class="inline-flex items-center justify-center min-w-[36px] h-9 px-3 rounded-xl bg-blue-50 text-blue-700 text-sm font-semibold">

                                            {{ $item->qty }}

                                        </span>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </x-card>

        </div>

        <!-- RIGHT -->
        <div class="space-y-6">

            <!-- MEMBER -->
            <x-card>

                <div class="mb-6">

                    <h2 class="text-lg font-semibold text-slate-900">
                        Member Information
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Informasi peminjam
                    </p>

                </div>

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center">

                        <span class="text-lg font-bold text-blue-600">

                            {{ substr($borrowing->user->name, 0, 1) }}

                        </span>

                    </div>

                    <div>

                        <h3 class="text-sm font-semibold text-slate-900">

                            {{ $borrowing->user->name }}

                        </h3>

                        <p class="text-sm text-slate-500 mt-1">

                            {{ $borrowing->user->email }}

                        </p>

                        @if ($borrowing->user->memid)
                            <p class="text-xs text-slate-400 mt-1">

                                {{ $borrowing->user->memid }}

                            </p>
                        @endif

                    </div>

                </div>

            </x-card>

            <!-- SUMMARY -->
            <x-card>

                <div class="mb-6">

                    <h2 class="text-lg font-semibold text-slate-900">
                        Summary
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan transaksi
                    </p>

                </div>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">

                        <span class="text-sm text-slate-500">
                            Total Item
                        </span>

                        <span class="text-sm font-semibold text-slate-900">

                            {{ $borrowing->items->count() }}

                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <span class="text-sm text-slate-500">
                            Total Qty
                        </span>

                        <span class="text-sm font-semibold text-slate-900">

                            {{ $borrowing->items->sum('qty') }}

                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <span class="text-sm text-slate-500">
                            Status
                        </span>

                        <span class="text-sm font-semibold text-slate-900 capitalize">

                            {{ $borrowing->status }}

                        </span>

                    </div>

                </div>

            </x-card>

            <!-- ACTIONS -->
            <x-card x-data>

                <div class="mb-6">

                    <h2 class="text-lg font-semibold text-slate-900">
                        Actions
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Kelola transaksi
                    </p>

                </div>

                <div class="space-y-3">

                    @if ($borrowing->status !== 'returned')
                        <button type="button"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium transition-colors"
                            x-on:click="
                                document.getElementById('borrowing_id').value = '{{ $borrowing->id }}';
                                document.getElementById('transaction_id').value = '{{ $borrowing->transaction_code }}';
                                document.getElementById('member_name').innerText = '{{ $borrowing->user->name }}';

                                $dispatch('open-modal', 'return-book')
                            ">

                            <x-icon name="refresh" class="w-4 h-4" />

                            Process Return

                        </button>
                    @endif

                    <x-button href="{{ route('admin.borrowings.index') }}" variant="outline" class="w-full justify-center">

                        Back

                    </x-button>

                </div>

            </x-card>

        </div>

    </div>

    <!-- RETURN MODAL -->
    <x-modal name="return-book" title="Process Book Return" maxWidth="lg">

        <form action="{{ route('admin.borrowings.return') }}" method="POST" class="space-y-6">

            @csrf

            <!-- HIDDEN -->
            <input type="hidden" name="borrowing_id" id="borrowing_id">

            <!-- TRANSACTION -->
            <div class="space-y-2">

                <label class="text-sm font-semibold text-slate-700">
                    Transaction ID
                </label>

                <input type="text" id="transaction_id" readonly
                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-700">

            </div>

            <!-- MEMBER -->
            <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3">

                <p class="text-xs text-slate-500">
                    Member
                </p>

                <p class="text-sm font-semibold text-slate-900" id="member_name">

                    -

                </p>

            </div>

            <!-- INFO -->
            <div class="rounded-xl bg-blue-50 border border-blue-100 px-4 py-3">

                <p class="text-sm text-blue-700">
                    Pastikan buku sudah diterima sebelum memproses pengembalian.
                </p>

            </div>

            <!-- CONDITION -->
            <div class="space-y-2">

                <label class="text-sm font-semibold text-slate-700">
                    Book Condition
                </label>

                <select name="condition"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">

                    <option value="good">
                        Good
                    </option>

                    <option value="damaged">
                        Damaged
                    </option>

                    <option value="lost">
                        Lost
                    </option>

                </select>

            </div>

            <!-- NOTES -->
            <div class="space-y-2">

                <label class="text-sm font-semibold text-slate-700">
                    Notes
                </label>

                <textarea name="notes" rows="3" placeholder="Optional notes..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>

            </div>

            <!-- FOOTER -->
            <div class="flex gap-3 pt-4 border-t border-slate-100">

                <x-button type="button" variant="outline" class="flex-1 justify-center"
                    x-on:click="$dispatch('close-modal', 'return-book')">

                    Cancel

                </x-button>

                <x-button type="submit" class="flex-1 justify-center">

                    Process Return

                </x-button>

            </div>

        </form>

    </x-modal>

@endsection
