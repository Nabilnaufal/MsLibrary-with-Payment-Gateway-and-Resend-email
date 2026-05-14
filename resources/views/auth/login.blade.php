@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Selamat Datang Kembali</h1>
        <p class="text-slate-500 mt-2">Masuk ke Akunmu Untuk Melanjutkan</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <x-input type="email" name="email" label="Email Address" placeholder="Enter your email" icon="mail" required
            autofocus />

        <!-- Password -->
        <x-input type="password" name="password" label="Password" placeholder="Enter your password" icon="lock"
            required />

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember"
                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm text-slate-600">Ingat saya</span>
            </label>

            <a href="{{ route('password.request') }}"
                class="text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors">
                Forgot password?
            </a>
        </div>

        <!-- Submit Button -->
        <x-button type="submit" class="w-full" size="lg">
            Masuk
        </x-button>
    </form>

    <!-- Divider -->
    <div class="relative my-8">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-4 bg-white/80 text-slate-500">New to LibraryMS?</span>
        </div>
    </div>

    <!-- Register Link -->
    <x-button href="{{ route('register') }}" variant="outline" class="w-full">
        Buat Akun
    </x-button>
@endsection
