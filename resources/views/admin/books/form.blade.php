@extends('layouts.admin')

@section('title', isset($book) ? 'Edit Book' : 'Add New Book')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <a href="{{ route('admin.books.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors mb-4">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Back to Books
        </a>
        <h1 class="text-2xl font-bold text-slate-900">{{ isset($book) ? 'Edit Buku' : 'Tambah Buku Baru' }}</h1>
        <p class="text-slate-500 mt-1">
            {{ isset($book) ? 'Update informasi buku' : 'Isi data-data buku baru' }}</p>
    </div>

    <!-- Form -->
    <form action="{{ isset($book) ? route('admin.books.update', $book) : route('admin.books.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @if (isset($book))
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <x-card>
                    <h2 class="text-lg font-semibold text-slate-900 mb-6">Informasi Buku</h2>

                    <div class="space-y-5">
                        <x-input name="title" label="Judul Buku" placeholder="Masukan Judul Buku" :value="$book->title ?? ''"
                            required />

                        <x-input name="author" label="Penulis" placeholder="Masukan Nama Penulis" :value="$book->author ?? ''"
                            required />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <x-input name="isbn" label="ISBN" placeholder="978-0-000-00000-0" :value="$book->isbn ?? ''"
                                required />

                            <div class="space-y-1.5">
                                <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori <span
                                        class="text-red-500">*</span></label>
                                <select name="category_id" id="category_id" required
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition-colors">

                                    <option value="">Select category</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ isset($book) && $book->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <x-input name="publisher" label="Publisher" placeholder="Masukan Nama Publisher"
                                :value="$book->publisher ?? ''" />

                            <x-input type="number" name="year" label="Tahun Terbit" placeholder="2024"
                                :value="$book->year ?? ''" />
                        </div>

                        <div class="space-y-1.5">
                            <label for="description" class="block text-sm font-medium text-slate-700">Descripsi</label>
                            <textarea name="description" id="description" rows="4" placeholder="Enter book description..."
                                class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition-colors">{{ old('description', $book->description ?? '') }}</textarea>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <h2 class="text-lg font-semibold text-slate-900 mb-6">Informasi Stok</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <x-input type="number" name="stock" label="Total Stock" placeholder="0" :value="$book->stock ?? '1'"
                            required />

                        <x-input name="location" label="Lokasi Rak simpan" placeholder="e.g., A-12-3" :value="$book->location ?? ''" />

                        <x-input type="number" name="price" label="Harga Buku (Rp)" placeholder="Rp.10.000"
                            :value="$book->price ?? ''" step="0.01" />
                    </div>
                </x-card>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Cover Image -->
                <x-card>
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Cover Image</h2>

                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-blue-400 transition-colors cursor-pointer"
                        onclick="document.getElementById('cover').click()">
                        <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <x-icon name="book" class="w-8 h-8 text-slate-400" />
                        </div>
                        <p class="text-sm font-medium text-slate-700">Click to upload</p>
                        <p class="text-xs text-slate-500 mt-1">PNG, JPG up to 2MB</p>
                        <input type="file" name="cover" id="cover" accept="image/*" class="hidden">
                        @if (isset($book) && $book->cover)
                            <img src="{{ asset($book->cover) }}" class="w-full h-40 object-cover rounded-lg mb-3">
                        @endif
                    </div>
                </x-card>

                <!-- Actions -->
                <x-card>
                    <h2 class="text-lg font-semibold text-slate-900 mb-4">Actions</h2>

                    <div class="space-y-3">
                        <x-button type="submit" class="w-full">
                            <x-icon name="check" class="w-4 h-4" />
                            {{ isset($book) ? 'Update Buku' : 'Tambah Buku' }}
                        </x-button>

                        <x-button type="button" variant="outline" class="w-full" href="{{ route('admin.books.index') }}">
                            Cancel
                        </x-button>
                    </div>
                </x-card>
            </div>
        </div>
    </form>
@endsection
