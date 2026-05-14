@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Settings</h1>
        <p class="text-slate-500 mt-1">Konfigurasi Pengaturan Sistem Perpustakaan</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- General Settings -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-6">General Settings</h2>

                <div class="space-y-5">
                    <x-input name="library_name" label="Nama Perpustakaan" placeholder="Masukan Nama Perpustakaan"
                        value="{{ old('library_name', $settings->library_name) }}" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <x-input type="email" name="contact_email" label="Contact Email" placeholder="library@example.com"
                            value="{{ old('contact_email', $settings->contact_email) }}" />
                        <x-input name="contact_phone" label="Contact Phone" placeholder="+1 234 567 890"
                            value="{{ old('contact_phone', $settings->contact_phone) }}" />
                    </div>

                    <div class="space-y-1.5">
                        <label for="address" class="block text-sm font-medium text-slate-700">Alamat</label>
                        <textarea name="address" id="address" rows="2"
                            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-colors">{{ old('address', $settings->address) }}</textarea>
                    </div>
                </div>
            </x-card>

            <!-- Borrowing Settings -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-6">Borrowing Settings</h2>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <x-input type="number" name="borrow_duration" label="Masa Peminjaman Default (hari)"
                            value="{{ old('borrow_duration', $settings->borrow_duration) }}" />
                        <x-input type="number" name="max_books" label="Maximal Buku per Member (Standard)"
                            value="{{ old('max_books', $settings->max_books) }}" />
                    </div>
                </div>
            </x-card>

            <!-- Fine Settings -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-6">Fine Settings</h2>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <x-input type="number" name="fine_per_day" label="Denda Per Hari (Rp)"
                            value="{{ old('fine_per_day', $settings->fine_per_day) }}" step="0.01" />
                        <x-input type="number" name="max_fine" label="Denda Maximum (Rp)"
                            value="{{ old('max_fine', $settings->max_fine) }}" step="0.01" />
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="auto_suspend" id="auto_suspend"
                            {{ $settings->auto_suspend ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <label for="auto_suspend" class="text-sm text-slate-700">Otomatis suspend member dengan
                            keterlambatan lebih dari 30 hari</label>
                    </div>
                </div>
            </x-card>


            <!-- Save Button -->
            <div class="flex justify-end">
                <x-button type="submit">
                    <x-icon name="check" class="w-4 h-4" />
                    Save Settings
                </x-button>
            </div>
        </div>
    </form>
@endsection
