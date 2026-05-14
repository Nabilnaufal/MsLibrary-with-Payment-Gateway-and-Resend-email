@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Create your account</h1>
        <p class="text-slate-500 mt-2">Gabung Ke LibraryMS Untuk Dapat Mengakses Ribuan Buku</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <x-input type="text" name="name" label="Full Name" placeholder="Enter your full name" icon="user" required
            autofocus />

        <!-- Email -->
        <x-input type="email" name="email" label="Email Address" placeholder="Enter your email" icon="mail"
            required />

        <!-- Password -->
        <x-input type="password" name="password" label="Password" placeholder="Create a strong password" icon="lock"
            helper="Must be at least 8 characters" required />

        <!-- Confirm Password -->
        <x-input type="password" name="password_confirmation" label="Confirm Password" placeholder="Confirm your password"
            icon="lock" required />

        <!-- Terms -->
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" name="terms" required
                class="w-4 h-4 mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <span class="text-sm text-slate-600">
                I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a> and <a
                    href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
            </span>
        </label>

        <!-- Submit Button -->
        <x-button type="submit" class="w-full" size="lg">
            Daftar Akun
        </x-button>
    </form>

    <!-- Divider -->
    <div class="relative my-8">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-4 bg-white/80 text-slate-500">Sudah Punya Akun?</span>
        </div>
    </div>

    <!-- Login Link -->
    <x-button href="{{ route('login') }}" variant="outline" class="w-full">
        Masuk Disini
    </x-button>
@endsection
