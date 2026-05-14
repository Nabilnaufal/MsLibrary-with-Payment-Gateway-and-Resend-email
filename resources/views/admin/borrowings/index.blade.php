@extends('layouts.admin')

@section('title', 'Borrowing Transactions')

@section('content')

    <div x-data="returnBookHandler()">

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Borrowing Transactions
                </h1>

                <p class="text-slate-500 mt-1">
                    Atur Peminjaman Buku Dan Pengembalian
                </p>
            </div>

            <div class="flex gap-3">

                <!-- OPEN EMPTY MODAL -->
                <x-button
                    x-on:click="
                    resetReturnForm();
                    $dispatch('open-modal', 'return-book')
                ">
                    <x-icon name="refresh" class="w-4 h-4" />
                    Proses Pengembalian
                </x-button>

                <x-button href="{{ route('admin.borrowings.create') }}">
                    <x-icon name="plus" class="w-4 h-4" />
                    Pinjam Buku
                </x-button>

            </div>
        </div>

        <!-- Filters -->
        <x-card class="mb-6">

            <form method="GET" action="{{ route('admin.borrowings.index') }}">

                <div class="flex flex-col lg:flex-row lg:items-center gap-4">

                    <div class="flex-1">

                        <div class="relative">

                            <x-icon name="search"
                                class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari berdasarkan nama member atau judul buku dan TRX code..."
                                class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition-colors">

                        </div>

                    </div>

                    <select name="status"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-sm">

                        <option value="">All Status</option>

                        <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>
                            Dipinjam
                        </option>

                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>
                            Dikembalikan
                        </option>

                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>
                            Telat
                        </option>

                    </select>

                    <input type="date" name="date" value="{{ request('date') }}"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-sm">

                    <x-button type="submit">
                        Filter
                    </x-button>

                </div>

            </form>

        </x-card>

        <!-- TABLE -->
        <x-table>

            <x-slot:head>

                <tr>

                    <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">
                        Transaction ID
                    </th>

                    <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">
                        Member
                    </th>

                    <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">
                        Buku
                    </th>

                    <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">
                        Tanggal Peminjaman
                    </th>

                    <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">
                        Tenggat Waktu
                    </th>

                    <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">
                        Status
                    </th>

                    <th class="text-right text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">
                        Actions
                    </th>

                </tr>

            </x-slot:head>

            @foreach ($borrowings as $trx)
                <tr>

                    <!-- TRANSACTION -->
                    <td class="px-6 py-4 text-sm font-mono font-medium text-slate-900">
                        {{ $trx->transaction_code }}
                    </td>

                    <!-- MEMBER -->
                    <td class="px-6 py-4">

                        <div class="flex items-center gap-3">

                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">

                                <span class="text-xs font-semibold text-blue-600">
                                    {{ substr($trx->user->name, 0, 1) }}
                                </span>

                            </div>

                            <span class="text-sm font-medium text-slate-900">
                                {{ $trx->user->name }}
                            </span>

                        </div>

                    </td>

                    <!-- BOOK -->
                    <td class="px-6 py-4 text-sm text-slate-600">

                        @foreach ($trx->items as $item)
                            <div>
                                ◉ {{ $item->book->title }}
                                ({{ $item->qty }}x)
                            </div>
                        @endforeach

                    </td>

                    <!-- BORROW DATE -->
                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $trx->borrow_date->format('d-m-Y') }}
                    </td>

                    <!-- DUE DATE -->
                    <td class="px-6 py-4 text-sm text-slate-600">
                        {{ $trx->due_date->format('d-m-Y') }}
                    </td>

                    <!-- STATUS -->
                    <td class="px-6 py-4">

                        @if ($trx->status === 'borrowed')
                            <x-badge type="info" dot>
                                Dipinjam
                            </x-badge>
                        @elseif($trx->status === 'returned')
                            <x-badge type="success" dot>
                                Dikembalikan
                            </x-badge>
                        @else
                            <x-badge type="danger" dot>
                                Overdue
                            </x-badge>
                        @endif

                    </td>

                    <!-- ACTION -->
                    <td class="px-6 py-4">

                        <div class="flex items-center justify-end gap-2">

                            @if ($trx->status !== 'returned')
                                <button type="button"
                                    x-on:click="
                                    selectedBorrowingId = '{{ $trx->id }}';
                                    selectedTransactionCode = '{{ $trx->transaction_code }}';
                                    selectedMemberName = '{{ $trx->user->name }}';

                                    $dispatch('open-modal', 'return-book')
                                "
                                    class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition">
                                    Return
                                </button>
                            @endif

                            <a href="{{ route('admin.borrowings.show', $trx->id) }}"
                                class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"
                                title="View Details">

                                <x-icon name="eye" class="w-4 h-4" />

                            </a>

                        </div>

                    </td>

                </tr>
            @endforeach

            <x-slot:pagination>
                {{ $borrowings->links() }}
            </x-slot:pagination>

        </x-table>

        <!-- RETURN MODAL -->
        <x-modal name="return-book" title="Process Book Return" maxWidth="lg">

            <form action="{{ route('admin.borrowings.return') }}" method="POST" class="space-y-6">

                @csrf

                <!-- HIDDEN -->
                <input type="hidden" name="borrowing_id" :value="selectedBorrowingId">

                <!-- TRANSACTION -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-slate-700">
                        Transaction ID
                    </label>

                    <input type="text" name="transaction_id" x-model="selectedTransactionCode"
                        placeholder="Enter transaction ID"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">

                </div>

                <!-- MEMBER -->
                <div x-show="selectedMemberName" class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3">

                    <p class="text-xs text-slate-500">
                        Member
                    </p>

                    <p class="text-sm font-semibold text-slate-900" x-text="selectedMemberName">
                    </p>

                </div>

                <!-- INFO -->
                <div class="rounded-xl bg-blue-50 border border-blue-100 px-4 py-3">

                    <p class="text-sm text-blue-700">
                        Enter the transaction ID to automatically load borrowing details.
                    </p>

                </div>

                <!-- CONDITION -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-slate-700">
                        Book Condition
                    </label>

                    <select name="condition"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="good">Good</option>
                        <option value="damaged">Damaged</option>
                        <option value="lost">Lost</option>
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

    </div>

    <script>
        function returnBookHandler() {

            return {

                selectedBorrowingId: '',
                selectedTransactionCode: '',
                selectedMemberName: '',

                resetReturnForm() {

                    this.selectedBorrowingId = ''
                    this.selectedTransactionCode = ''
                    this.selectedMemberName = ''

                }

            }

        }
    </script>

@endsection
