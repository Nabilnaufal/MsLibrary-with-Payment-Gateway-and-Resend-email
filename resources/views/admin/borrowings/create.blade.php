@extends('layouts.admin')

@section('title', 'Create Borrowing')

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.borrowings.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors mb-4">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Back to Borrowings
        </a>

        <h1 class="text-2xl font-bold text-slate-900">
            Create Borrowing
        </h1>

        <p class="text-slate-500 mt-1">
            Buat transaksi peminjaman buku baru
        </p>
    </div>

    <form action="{{ route('admin.borrowings.store') }}" method="POST" x-data="borrowingForm()">

        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- LEFT -->
            <div class="xl:col-span-2 space-y-6">

                <!-- MEMBER -->
                <x-card>

                    <div class="flex items-center justify-between mb-6">

                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">
                                Member Information
                            </h2>

                            <p class="text-sm text-slate-500 mt-1">
                                Pilih member yang akan meminjam buku
                            </p>
                        </div>

                        <button type="button" x-on:click="openMemberModal = true"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium transition-colors">

                            <x-icon name="search" class="w-4 h-4" />
                            Select Member
                        </button>

                    </div>

                    <!-- Selected Member -->
                    <template x-if="selectedMember">

                        <div class="flex items-center justify-between border border-blue-200 bg-blue-50 rounded-2xl p-4">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">

                                    <x-icon name="user" class="w-6 h-6 text-blue-600" />
                                </div>

                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900" x-text="selectedMember.name"></h3>

                                    <p class="text-xs text-slate-500">
                                        Member Code:
                                        <span x-text="selectedMember.code"></span>
                                    </p>
                                </div>

                            </div>

                            <button type="button" x-on:click="selectedMember = null"
                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">

                                <x-icon name="x" class="w-4 h-4" />
                            </button>

                        </div>

                    </template>

                    <!-- Empty -->
                    <template x-if="!selectedMember">

                        <div class="border border-dashed border-slate-300 rounded-2xl p-8 text-center">

                            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">

                                <x-icon name="users" class="w-7 h-7 text-slate-400" />
                            </div>

                            <h3 class="text-sm font-semibold text-slate-900">
                                No member selected
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Pilih member terlebih dahulu
                            </p>

                        </div>

                    </template>

                    <input type="hidden" name="user_id" :value="selectedMember ? selectedMember.id : ''">

                </x-card>

                <!-- BORROW INFO -->
                <x-card>

                    <h2 class="text-lg font-semibold text-slate-900 mb-6">
                        Informasi Peminjaman
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <x-input type="date" name="borrow_date" label="Tanggal Peminjaman"
                            value="{{ old('borrow_date', now()->format('Y-m-d')) }}" />

                        <x-input type="date" name="due_date" label="Tenggat Waktu"
                            value="{{ old('due_date', now()->addDays($appSettings->borrow_duration)->format('Y-m-d')) }}"
                            readonly />

                    </div>

                    <div class="mt-5">

                        <label class="block text-sm font-medium text-slate-700 mb-1.5">
                            Notes
                        </label>

                        <textarea name="notes" rows="4" placeholder="Tambahkan catatan..."
                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"></textarea>

                    </div>

                </x-card>

                <!-- BOOKS -->
                <x-card>

                    <div class="flex items-center justify-between mb-6">

                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">
                                Borrowed Books
                            </h2>

                            <p class="text-sm text-slate-500 mt-1">
                                Tambahkan buku ke transaksi
                            </p>
                        </div>

                        <button type="button" x-on:click="openBookModal = true"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium transition-colors">

                            <x-icon name="plus" class="w-4 h-4" />
                            Add Book
                        </button>

                    </div>

                    <!-- EMPTY -->
                    <div x-show="books.length === 0"
                        class="border border-dashed border-slate-300 rounded-2xl p-10 text-center">

                        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">

                            <x-icon name="book" class="w-8 h-8 text-slate-400" />
                        </div>

                        <h3 class="text-sm font-semibold text-slate-900">
                            No books selected
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Tambahkan buku ke transaksi
                        </p>

                    </div>

                    <!-- TABLE -->
                    <div x-show="books.length > 0" class="overflow-x-auto">

                        <table class="w-full">

                            <thead>
                                <tr class="border-b border-slate-200">

                                    <th class="text-left text-xs font-semibold text-slate-500 uppercase py-3">
                                        Book
                                    </th>

                                    <th class="text-left text-xs font-semibold text-slate-500 uppercase py-3">
                                        Available
                                    </th>

                                    <th class="text-left text-xs font-semibold text-slate-500 uppercase py-3">
                                        Qty
                                    </th>

                                    <th class="text-right text-xs font-semibold text-slate-500 uppercase py-3">
                                        Action
                                    </th>

                                </tr>
                            </thead>

                            <tbody>

                                <template x-for="(book, index) in books" :key="book.id">

                                    <tr class="border-b border-slate-100">

                                        <!-- BOOK -->
                                        <td class="py-4">

                                            <div class="flex items-center gap-3">

                                                <img :src="book.cover" class="w-12 h-16 rounded-lg object-cover">

                                                <div>
                                                    <p class="text-sm font-medium text-slate-900" x-text="book.title"></p>

                                                    <p class="text-xs text-slate-500" x-text="book.author"></p>
                                                </div>

                                            </div>

                                        </td>

                                        <!-- AVAILABLE -->
                                        <td class="py-4 text-sm text-slate-600">
                                            <span x-text="book.available"></span>
                                        </td>

                                        <!-- QTY -->
                                        <td class="py-4">

                                            <input type="number" min="1" :max="book.available" x-model="book.qty"
                                                class="w-20 rounded-lg border border-slate-300 px-3 py-2 text-sm">

                                            <input type="hidden" :name="'books[' + index + '][id]'" :value="book.id">

                                            <input type="hidden" :name="'books[' + index + '][qty]'"
                                                :value="book.qty">

                                        </td>

                                        <!-- ACTION -->
                                        <td class="py-4 text-right">

                                            <button type="button" x-on:click="removeBook(index)"
                                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">

                                                <x-icon name="trash" class="w-4 h-4" />
                                            </button>

                                        </td>

                                    </tr>

                                </template>

                            </tbody>

                        </table>

                    </div>

                </x-card>

            </div>

            <!-- RIGHT -->
            <div class="space-y-6">

                <!-- SUMMARY -->
                <x-card>

                    <h2 class="text-lg font-semibold text-slate-900 mb-4">
                        Summary
                    </h2>

                    <div class="space-y-4">

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-500">
                                Total Buku
                            </span>

                            <span class="text-sm font-semibold text-slate-900" x-text="books.length"></span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-500">
                                Total Qty
                            </span>

                            <span class="text-sm font-semibold text-slate-900" x-text="totalQty()"></span>
                        </div>

                    </div>

                </x-card>

                <!-- ACTION -->
                <x-card>

                    <h2 class="text-lg font-semibold text-slate-900 mb-4">
                        Actions
                    </h2>

                    <div class="space-y-3">

                        <x-button type="submit" class="w-full">
                            <x-icon name="check" class="w-4 h-4" />
                            Create Borrowing
                        </x-button>

                        <x-button href="{{ route('admin.borrowings.index') }}" variant="outline" class="w-full">
                            Cancel
                        </x-button>

                    </div>

                </x-card>

            </div>

        </div>

        <!-- MEMBER MODAL -->
        <div x-show="openMemberModal" x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

            <div class="bg-white rounded-3xl shadow-xl w-full max-w-2xl overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-200">

                    <div class="flex items-center justify-between">

                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">
                                Select Member
                            </h2>

                            <p class="text-sm text-slate-500 mt-1">
                                Cari dan pilih member
                            </p>
                        </div>

                        <button type="button" x-on:click="openMemberModal = false"
                            class="p-2 rounded-lg hover:bg-slate-100">

                            <x-icon name="x" class="w-5 h-5" />
                        </button>

                    </div>

                    <!-- SEARCH -->
                    <div class="relative mt-5">

                        <x-icon name="search"
                            class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />

                        <input type="text" x-model="memberSearch" placeholder="Search member..."
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500">

                    </div>

                </div>

                <div class="p-6 max-h-[450px] overflow-y-auto">

                    <div class="space-y-3">

                        @foreach ($users as $user)
                            <div x-show="'{{ strtolower($user->name) }} {{ strtolower($user->memid ?? '') }}'.includes(memberSearch.toLowerCase())"
                                class="flex items-center justify-between border border-slate-200 rounded-2xl p-4 hover:border-blue-300 transition-colors">

                                <div class="flex items-center gap-4">

                                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center">

                                        <x-icon name="user" class="w-6 h-6 text-slate-500" />
                                    </div>

                                    <div>
                                        <h3 class="text-sm font-semibold text-slate-900">
                                            {{ $user->name }}
                                        </h3>

                                        <p class="text-xs text-slate-500">
                                            {{ $user->memid ?? 'MEM-000' }}
                                        </p>
                                    </div>

                                </div>

                                <button type="button"
                                    x-on:click='
                                        selectedMember = {
                                            id: {{ $user->id }},
                                            name: @json($user->name),
                                            code: @json($user->memid ?? 'MEM-000')
                                        };

                                        openMemberModal = false;
                                    '
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium transition-colors">

                                    Select
                                </button>

                            </div>
                        @endforeach

                    </div>

                </div>

            </div>

        </div>

        <!-- BOOK MODAL -->
        <div x-show="openBookModal" x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

            <div class="bg-white rounded-3xl shadow-xl w-full max-w-4xl overflow-hidden">

                <!-- HEADER -->
                <div class="px-6 py-5 border-b border-slate-200">

                    <div class="flex items-center justify-between">

                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">
                                Select Books
                            </h2>

                            <p class="text-sm text-slate-500 mt-1">
                                Cari dan tambahkan buku
                            </p>
                        </div>

                        <button type="button" x-on:click="openBookModal = false"
                            class="p-2 rounded-lg hover:bg-slate-100">

                            <x-icon name="x" class="w-5 h-5" />
                        </button>

                    </div>

                    <!-- SEARCH -->
                    <div class="relative mt-5">

                        <x-icon name="search"
                            class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />

                        <input type="text" x-model="bookSearch" placeholder="Search books..."
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500">

                    </div>

                </div>

                <!-- BOOK GRID -->
                <div class="p-6 max-h-[550px] overflow-y-auto">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        @foreach ($allBooks as $book)
                            <div x-show="'{{ strtolower($book->title) }} {{ strtolower($book->author) }}'.includes(bookSearch.toLowerCase())"
                                class="border border-slate-200 rounded-2xl p-4 hover:border-blue-300 transition-colors">

                                <div class="flex gap-4">

                                    <img src="{{ asset($book->cover) }}" class="w-20 h-28 object-cover rounded-xl">

                                    <div class="flex-1">

                                        <h3 class="text-sm font-semibold text-slate-900 line-clamp-2">
                                            {{ $book->title }}
                                        </h3>

                                        <p class="text-sm text-slate-500 mt-1">
                                            {{ $book->author }}
                                        </p>

                                        <div class="mt-3 space-y-1">

                                            <p class="text-xs text-slate-400">
                                                ISBN: {{ $book->isbn }}
                                            </p>

                                            <p class="text-xs text-slate-400">
                                                Available: {{ $book->available }}
                                            </p>

                                        </div>

                                        <button type="button"
                                            x-on:click='addBook({
                                                id: {{ $book->id }},
                                                title: @json($book->title),
                                                author: @json($book->author),
                                                available: {{ $book->available }},
                                                cover: @json(asset($book->cover)),
                                                qty: 1
                                            })'
                                            class="mt-4 w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium transition-colors">

                                            Add Book
                                        </button>

                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </form>

    <script>
        function borrowingForm() {
            return {

                openMemberModal: false,
                openBookModal: false,

                memberSearch: '',
                bookSearch: '',

                selectedMember: null,

                books: [],

                addBook(book) {

                    let exists = this.books.find(item => item.id === book.id)

                    if (exists) {
                        return
                    }

                    this.books.push(book)
                },

                removeBook(index) {
                    this.books.splice(index, 1)
                },

                totalQty() {

                    return this.books.reduce((total, item) => {
                        return total + Number(item.qty)
                    }, 0)

                }

            }
        }
    </script>
@endsection
