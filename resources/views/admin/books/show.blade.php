@extends('layouts.admin')

@section('title', 'Book Details')

@section('content')
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.books.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors mb-4">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Back to Books
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    {{ $book->title }}
                </h1>

                <p class="text-slate-500 mt-1">
                    Detail informasi buku
                </p>
            </div>

            <a href="{{ route('admin.books.edit', $book) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-colors">
                <x-icon name="edit" class="w-4 h-4" />
                Edit Book
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Main Detail -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Book Information -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-6">
                    Book Information
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Book Title</p>
                        <p class="font-medium text-slate-900">
                            {{ $book->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Author</p>
                        <p class="font-medium text-slate-900">
                            {{ $book->author }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">ISBN</p>
                        <p class="font-medium text-slate-900">
                            {{ $book->isbn }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Category</p>

                        <x-badge type="default">
                            {{ $book->category->name ?? '-' }}
                        </x-badge>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Publisher</p>
                        <p class="font-medium text-slate-900">
                            {{ $book->publisher ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Publication Year</p>
                        <p class="font-medium text-slate-900">
                            {{ $book->year ?? '-' }}
                        </p>
                    </div>

                </div>

                <div class="mt-6">
                    <p class="text-sm text-slate-500 mb-2">Description</p>

                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-slate-700 leading-relaxed">
                        {{ $book->description ?? 'No description available.' }}
                    </div>
                </div>
            </x-card>

            <!-- Stock Information -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-6">
                    Stock Information
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Total Stock</p>
                        <p class="font-semibold text-slate-900 text-lg">
                            {{ $book->stock }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Available</p>

                        @if ($book->available > 0)
                            <x-badge type="success">
                                {{ $book->available }} Available
                            </x-badge>
                        @else
                            <x-badge type="warning">
                                Out of Stock
                            </x-badge>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Shelf Location</p>
                        <p class="font-medium text-slate-900">
                            {{ $book->location ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 mb-1">Book Price</p>
                        <p class="font-medium text-slate-900">
                            Rp {{ number_format($book->price ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                </div>
            </x-card>

        </div>

        <!-- Sidebar -->
        <div class="space-y-6">

            <!-- Cover -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-4">
                    Cover Image
                </h2>

                @if ($book->cover)
                    <img src="{{ asset($book->cover) }}" class="w-full rounded-2xl object-cover border border-slate-200">
                @else
                    <div
                        class="h-72 rounded-2xl border-2 border-dashed border-slate-300 flex flex-col items-center justify-center text-slate-400">
                        <x-icon name="book" class="w-12 h-12 mb-3" />

                        <p class="text-sm">
                            No cover image
                        </p>
                    </div>
                @endif
            </x-card>

            <!-- Quick Actions -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-4">
                    Actions
                </h2>

                <div class="space-y-3">

                    <a href="{{ route('admin.books.edit', $book) }}"
                        class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white transition-colors">
                        <x-icon name="edit" class="w-4 h-4" />
                        Edit Book
                    </a>

                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white transition-colors">
                            <x-icon name="trash" class="w-4 h-4" />
                            Delete Book
                        </button>
                    </form>

                </div>
            </x-card>

        </div>

    </div>
@endsection
