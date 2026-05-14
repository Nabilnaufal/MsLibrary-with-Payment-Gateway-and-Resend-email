@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Set new password</h1>
        <p class="text-slate-500 mt-2">Create a strong password for your account</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <x-input 
            type="email" 
            name="email" 
            label="Email Address" 
            :value="old('email', $request->email)"
            icon="mail"
            required
            readonly
        />

        <!-- New Password -->
        <x-input 
            type="password" 
            name="password" 
            label="New Password" 
            placeholder="Enter your new password"
            icon="lock"
            helper="Must be at least 8 characters"
            required
            autofocus
        />

        <!-- Confirm Password -->
        <x-input 
            type="password" 
            name="password_confirmation" 
            label="Confirm New Password" 
            placeholder="Confirm your new password"
            icon="lock"
            required
        />

        <!-- Submit Button -->
        <x-button type="submit" class="w-full" size="lg">
            Reset Password
        </x-button>
    </form>

    <!-- Back to Login -->
    <div class="mt-8 text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to sign in
        </a>
    </div>
@endsection
