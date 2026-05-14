<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LibraryMS') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="font-sans antialiased bg-slate-50">
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">

            <!-- Logo -->
            <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-200">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>

                <span class="text-lg font-bold text-slate-800">
                    {{ $appSettings->library_name ?? 'LibraryMS' }}
                </span>
            </div>

            @php
                $role = auth()->user()->role;
            @endphp

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">

                {{-- ========================================= --}}
                {{-- SUPER ADMIN --}}
                {{-- ========================================= --}}
                @if ($role == 'superadmin')
                    <x-nav-link href="{{ route('superadmin.dashboard') }}" :active="request()->routeIs('superadmin.dashboard')">
                        <x-icon name="dashboard" />
                        Dashboard
                    </x-nav-link>

                    <x-nav-link href="{{ route('admin.activity.index') }}" :active="request()->routeIs('admin.activity.*')">
                        <x-icon name="activity" />
                        Activity Log
                    </x-nav-link>

                    <x-nav-link href="{{ route('admin.settings.index') }}" :active="request()->routeIs('admin.settings.*')">
                        <x-icon name="settings" />
                        Settings
                    </x-nav-link>
                @endif

                {{-- ========================================= --}}
                {{-- ADMIN --}}
                {{-- ========================================= --}}
                @if ($role == 'admin')
                    <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                        <x-icon name="dashboard" />
                        Dashboard
                    </x-nav-link>

                    <x-nav-link href="{{ route('admin.books.index') }}" :active="request()->routeIs('admin.books.*')">
                        <x-icon name="book" />
                        Books
                    </x-nav-link>

                    <x-nav-link href="{{ route('admin.categories.index') }}" :active="request()->routeIs('admin.categories.*')">
                        <x-icon name="folder" />
                        Categories
                    </x-nav-link>

                    <x-nav-link href="{{ route('admin.borrowings.index') }}" :active="request()->routeIs('admin.borrowings.*')">
                        <x-icon name="exchange" />
                        Borrowing
                    </x-nav-link>

                    <x-nav-link href="{{ route('admin.overdue.index') }}" :active="request()->routeIs('admin.overdue.*')">
                        <x-icon name="clock" />
                        Overdue
                    </x-nav-link>

                    <x-nav-link href="{{ route('admin.members.index') }}" :active="request()->routeIs('admin.members.*')">
                        <x-icon name="users" />
                        Members
                    </x-nav-link>
                @endif

            </nav>

            <!-- User Info -->
            <div class="p-4 border-t border-slate-200">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50">

                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-sm font-semibold text-blue-600">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900 truncate">
                            {{ Auth::user()->name ?? 'Admin User' }}
                        </p>

                        <p class="text-xs text-slate-500 truncate">
                            {{ Auth::user()->email ?? 'admin@library.com' }}
                        </p>
                    </div>

                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">

            <!-- Topbar -->
            <header class="sticky top-0 z-40 h-16 bg-white border-b border-slate-200">
                <div class="h-full px-4 lg:px-8 flex items-center justify-between">

                    <!-- Mobile Menu -->
                    <button type="button" onclick="toggleSidebar()"
                        class="lg:hidden p-2 -ml-2 rounded-lg text-slate-500 hover:bg-slate-100">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16">
                            </path>
                        </svg>
                    </button>

                    <!-- Page Title -->
                    <h1 class="text-lg font-semibold text-slate-800 hidden lg:block">
                        @yield('title', 'Dashboard')
                    </h1>

                    <!-- Right Actions -->
                    <div class="flex items-center gap-2">

                        <!-- Notification -->
                        <button type="button"
                            class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>

                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>

                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 lg:p-8">

                {{-- Flash Message --}}
                @if (session('success'))
                    <x-alert type="success" class="mb-6">
                        {{ session('success') }}
                    </x-alert>
                @endif

                @if (session('error'))
                    <x-alert type="error" class="mb-6">
                        {{ session('error') }}
                    </x-alert>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Overlay -->
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden hidden">
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

    @stack('scripts')
</body>

</html>
