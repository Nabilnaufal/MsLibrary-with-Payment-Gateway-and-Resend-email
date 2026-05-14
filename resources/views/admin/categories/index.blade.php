@extends('layouts.admin')

@section('title', 'Categories Management')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Categories Management</h1>
            <p class="text-slate-500 mt-1">Kelompokan Buku Berdasakan Kategori</p>
        </div>
        <x-button x-data x-on:click="$dispatch('open-modal', 'add-category')">
            <x-icon name="plus" class="w-4 h-4" />
            Add Category
        </x-button>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">


        @foreach ($categories as $category)
            <x-card hover class="relative group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-12 bg-{{ $category['color'] }}-100 rounded-xl flex items-center justify-center">
                        <x-icon name="folder" class="w-6 h-6 text-{{ $category['color'] }}-600" />
                    </div>
                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button type="button" x-data
                            x-on:click="$dispatch('open-modal', 'edit-category-{{ $category->id }}')"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                            title="Edit">
                            <x-icon name="edit" class="w-4 h-4" />
                        </button>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Delete">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-slate-900 mb-1">{{ $category['name'] }}</h3>
                <p class="text-sm text-slate-500 mb-4 line-clamp-2">{{ $category['description'] }}</p>

                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <span class="text-sm text-slate-500">{{ $category->books_count }} books</span>
                    <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-700">View books</a>
                </div>
            </x-card>

            {{-- edit --}}
            <x-modal name="edit-category-{{ $category->id }}" title="Edit Category" maxWidth="md">

                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-input name="name" label="Category Name" value="{{ $category->name }}" required />

                    <x-input name="color" label="Category Color" value="{{ $category->color }}" required />

                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-slate-700">Description</label>
                        <textarea name="description" rows="3" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                {{ $category->description }}
            </textarea>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <x-button type="button" variant="outline"
                            x-on:click="$dispatch('close-modal', 'edit-category-{{ $category->id }}')">
                            Cancel
                        </x-button>

                        <x-button type="submit">
                            Update
                        </x-button>
                    </div>
                </form>

            </x-modal>
        @endforeach
    </div>

    <!-- Add/Edit Category Modal -->
    <x-modal name="add-category" title="Add New Category" maxWidth="md">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-5">
            @csrf

            <x-input name="name" label="Category Name" placeholder="Masukan Nama Kategori" required />

            <x-input name="color" label="Category Color" placeholder="Masukan Warna (Dalam Bahasa Inggris)" required />

            <div class="space-y-1.5">
                <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                <textarea name="description" id="description" rows="3" placeholder="Brief description of the category..."
                    class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-colors"></textarea>
            </div>

            <div class="flex gap-3 pt-4">
                <x-button type="button" variant="outline" class="flex-1 justify-center"
                    x-on:click="$dispatch('close-modal', 'add-category')">
                    Cancel
                </x-button>
                <x-button type="submit" class="flex-1">Add Category</x-button>
            </div>
        </form>
    </x-modal>


@endsection
