@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Profile Settings</h1>
        <p class="text-slate-500 mt-1">Atur Informasi Akunmu</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Photo & Summary -->
        <div class="lg:col-span-1">
            <x-card class="text-center">
                <!-- Avatar -->
                <div class="relative inline-block">
                    <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto">
                        <span class="text-3xl font-bold text-blue-600">{{ substr(Auth::user()->name ?? 'J', 0, 1) }}</span>
                    </div>

                </div>

                <h2 class="text-xl font-semibold text-slate-900 mt-4">{{ Auth::user()->name ?? 'John Doe' }}</h2>
                <p class="text-sm text-slate-500">{{ Auth::user()->email ?? 'john@example.com' }}</p>

                <div class="mt-6 pt-6 border-t border-slate-100">
                    <div class="flex justify-center gap-8 text-center">
                        <div>
                            <p class="text-2xl font-bold text-slate-900">27</p>
                            <p class="text-xs text-slate-500">Buku Dibaca</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-slate-900">3</p>
                            <p class="text-xs text-slate-500">Saat Ini Dipinjam</p>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Profile Form -->
        <div class="lg:col-span-2">
            <form action="{{ route('member.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Personal Information -->
                <x-card>
                    <h2 class="text-lg font-semibold text-slate-900 mb-6">Personal Information</h2>

                    <div class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-1 gap-5">
                            <x-input name="name" label="Nama Lengkap" placeholder="Masukan Nama Depan"
                                value="{{ auth()->user()->name ?? old('name') }}" required />
                        </div>

                        <x-input type="email" name="email" label="Alamat email" placeholder="Masukan email"
                            value="{{ auth()->user()->email ?? old('email') }}" required />

                        <x-input name="phone" label="Nomor handphone" placeholder="+62 834 567 890"
                            value="{{ auth()->user()->phone ?? old('phone') }}" />
                    </div>
                </x-card>

                <!-- Address -->
                <x-card>
                    <h2 class="text-lg font-semibold text-slate-900 mb-6">Address</h2>

                    <div class="space-y-5">
                        <x-input name="address" label="Alamat" placeholder="Masukan Alamat mu"
                            value="{{ auth()->user()->address ?? old('address') }}" />

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <x-input name="city" label="Kota" placeholder="City"
                                value="{{ auth()->user()->city ?? old('city') }}" />
                            <x-input name="state" label="Provinsi" placeholder="State"
                                value="{{ auth()->user()->state ?? old('state') }}" />
                            <x-input name="zip" label="Kode Pos" placeholder="12345"
                                value="{{ auth()->user()->zip ?? old('zip') }}" />
                        </div>
                    </div>
                </x-card>

                <!-- Save Button -->
                <div class="flex justify-end">
                    <x-button type="submit">
                        <x-icon name="check" class="w-4 h-4" />
                        Save Changes
                    </x-button>
                </div>
            </form>
        </div>
    </div>
@endsection
