@extends('layouts.admin')

@section('title', 'Books Management')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Books Management</h1>
            <p class="text-slate-500 mt-1">Atur Koleksi Bukumu Disini</p>
        </div>
        <x-button href="{{ route('admin.books.create') }}">
            <x-icon name="plus" class="w-4 h-4" />
            Add New Book
        </x-button>
    </div>

    <!-- Filters -->
    <x-card class="mb-6">
        <form method="GET" action="{{ route('admin.books.index') }}">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <div class="relative">
                        <x-icon name="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
                        <input type="text" name="search" placeholder="Cari berdasarkan judul,penulis,atau ISBN..."
                            class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition-colors">
                    </div>
                </div>

                <!-- Category Filter -->
                <select name="category_id"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Status Filter -->
                <select name="status"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>
                        Dipinjam
                    </option>
                </select>
                <x-button type="submit">
                    Filter
                </x-button>

            </div>
        </form>
    </x-card>

    <!-- Books Table -->
    <x-table>
        <x-slot:head>
            <tr>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Buku</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Kategori</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">ISBN</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Stok</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Status</th>
                <th class="text-right text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Aksi</th>
            </tr>
        </x-slot:head>


        @foreach ($books as $book)
            <tr>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-16 bg-slate-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <img src="{{ asset($book->cover) }} " class="w-12 h-16 object-cover rounded-lg" alt="">
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ $book['title'] }}</p>
                            <p class="text-sm text-slate-500">{{ $book['author'] }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <x-badge type="default">{{ $book->category->name ?? '-' }}</x-badge>
                </td>
                <td class="px-6 py-4 text-sm text-slate-600 font-mono">{{ $book['isbn'] }}</td>
                <td class="px-6 py-4 text-sm text-slate-600">
                    {{ $book['available'] }} / {{ $book['stock'] }}
                </td>
                <td class="px-6 py-4">
                    @if ($book['available'] > 0)
                        <x-badge type="success" dot>Available</x-badge>
                    @else
                        <x-badge type="warning" dot>All Borrowed</x-badge>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.books.show', $book) }}"
                            class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"
                            title="View">
                            <x-icon name="eye" class="w-4 h-4" />
                        </a>
                        <a href="{{ route('admin.books.edit', $book) }}"
                            class="p-2 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                            title="Edit">
                            <x-icon name="edit" class="w-4 h-4" />
                        </a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Delete">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>
            <div class="px-6 py-4">
                {{ $books->withQueryString()->links() }}
            </div>
        </x-slot:pagination>
    </x-table>
@endsection
