@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
    <!-- Page Header -->
    <center>
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-900">Change Password</h1>
            <p class="text-slate-500 mt-1">Perbaharui Kata Sandi Akunmu</p>
        </div>

        <div class="max-w-xl">
            <x-card>
                <form action="{{ route('member.password.update') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-input type="password" name="current_password" label="Password Saat ini"
                        placeholder="Enter your current password" icon="lock" required />

                    <x-input type="password" name="password" label="Password Baru" placeholder="Enter new password"
                        icon="lock" helper="Must be at least 8 characters with a mix of letters and numbers" required />

                    <x-input type="password" name="password_confirmation" label="Konfirmasi Password Baru"
                        placeholder="Confirm new password" icon="lock" required />

                    <!-- Password Requirements -->
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <p class="text-sm font-medium text-slate-700 mb-2">Password Requirements:</p>
                        <ul class="text-sm text-slate-500 space-y-1">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                At least 8 characters long
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Contains at least one uppercase letter
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Contains at least one number
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Contains at least one special character
                            </li>
                        </ul>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <x-button type="button" variant="outline" href="{{ route('member.profile') }}">
                            Cancel
                        </x-button>
                        <x-button type="submit">
                            <x-icon name="check" class="w-4 h-4" />
                            Update Password
                        </x-button>
                    </div>
                </form>
            </x-card>

            <!-- Security Tips -->
            <x-alert type="info" class="mt-6" :dismissible="false">
                <strong>Security Tip:</strong> Jangan Pernah Berikan Identitas Akunmu Pada Orang lain !!
            </x-alert>
        </div>
    </center>
@endsection
