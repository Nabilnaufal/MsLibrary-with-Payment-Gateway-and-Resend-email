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
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ route('member.dashboard') }}" class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <span class="text-lg font-bold text-slate-800">LibraryMS</span>
                        </a>

                        <!-- Desktop Navigation -->
                        <div class="hidden md:flex items-center ml-10 space-x-1">
                            <a href="{{ route('member.dashboard') }}"
                                class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100' }} transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ route('member.borrowed') }}"
                                class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.borrowed') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100' }} transition-colors">
                                Borrowed Books
                            </a>
                            <a href="{{ route('member.history') }}"
                                class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.history') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100' }} transition-colors">
                                History
                            </a>
                            <a href="{{ route('member.card') }}"
                                class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.card') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100' }} transition-colors">
                                Membership Card
                            </a>

                            <a href="{{ route('member.plan') }}"
                                class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.plan') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-100' }} transition-colors">
                                Upgrade Plan
                            </a>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center gap-4">
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" onclick="toggleUserMenu()"
                                class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-100 transition-colors">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                    <span
                                        class="text-sm font-semibold text-blue-600">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</span>
                                </div>
                                <span
                                    class="hidden md:block text-sm font-medium text-slate-700">{{ Auth::user()->name ?? 'User' }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="user-menu"
                                class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-200 py-1 z-50">
                                <a href="{{ route('member.profile') }}"
                                    class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    Profile
                                </a>
                                <a href="{{ route('member.password') }}"
                                    class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                    Change Password
                                </a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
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

                        <!-- Mobile Menu Button -->
                        <button type="button" onclick="toggleMobileMenu()"
                            class="md:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation -->
                <div id="mobile-menu" class="hidden md:hidden pb-4">
                    <div class="flex flex-col space-y-1">
                        <a href="{{ route('member.dashboard') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('member.borrowed') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.borrowed') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">
                            Borrowed Books
                        </a>
                        <a href="{{ route('member.history') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.history') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">
                            History
                        </a>
                        <a href="{{ route('member.card') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.card') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">
                            Membership Card
                        </a>

                        <a href="{{ route('member.plan') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('member.plan') ? 'bg-blue-50 text-blue-600' : 'text-slate-600' }}">
                            Upgrade Plan
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Flash Messages -->
            @if (session('success'))
                <x-alert type="success" class="mb-6">{{ session('success') }}</x-alert>
            @endif

            @if (session('error'))
                <x-alert type="error" class="mb-6">{{ session('error') }}</x-alert>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleUserMenu() {
            document.getElementById('user-menu').classList.toggle('hidden');
        }

        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }

        // Close menus when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('user-menu');
            if (!event.target.closest('[onclick="toggleUserMenu()"]') && !userMenu.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
