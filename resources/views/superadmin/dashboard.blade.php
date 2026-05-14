@extends('layouts.admin')

@section('title', 'Super Admin Dashboard')

@section('content')
    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">System Overview</h1>
        <p class="text-slate-500 mt-1">Analisis dan Manajemen Sistem Secara Lengkap</p>
    </div>

    <!-- System Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <x-stat-card title="Total Buku" value="{{ $total_books }}" icon="book" color="blue" />
        <x-stat-card title="Total Member" value="{{ $active_members }}" icon="users" color="green" />
        <x-stat-card title="Admin User" value="{{ $total_admin }}" icon="user" color="purple" />
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Borrowing Trends Chart -->
        <x-card>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-900">
                    Borrowing Trends
                </h2>

                <select onchange="window.location.href = this.value"
                    class="px-4 py-2 rounded-lg border border-slate-200 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500">

                    <option value="{{ route('superadmin.dashboard', ['range' => 7]) }}" {{ $range == 7 ? 'selected' : '' }}>
                        Last 7 Days
                    </option>

                    <option value="{{ route('superadmin.dashboard', ['range' => 30]) }}"
                        {{ $range == 30 ? 'selected' : '' }}>
                        Last 30 Days
                    </option>

                    <option value="{{ route('superadmin.dashboard', ['range' => 90]) }}"
                        {{ $range == 90 ? 'selected' : '' }}>
                        Last 90 Days
                    </option>
                </select>
            </div>

            <canvas id="borrowingChart" height="120"></canvas>
        </x-card>

        <!-- Category Distribution -->
        <x-card>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-slate-900">Books by Category</h2>
            </div>

            <div class="space-y-4">
                @foreach ($categoryData as $cat)
                    <div>
                        <div class="flex items-center justify-between mb-1">

                            <span class="text-sm font-medium text-slate-700">
                                {{ $cat['name'] }}
                            </span>

                            <span class="text-sm text-slate-500">
                                {{ $cat['count'] }} ({{ $cat['percent'] }}%)
                            </span>

                        </div>

                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full" style="width: {{ $cat['percent'] }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>

    <!-- Admin Management Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Admin Users List -->
        <div class="lg:col-span-2">
            <x-card>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-slate-900">Admin Users</h2>
                    <x-button x-data x-on:click="$dispatch('open-modal', 'add-admin')">
                        <x-icon name="plus" class="w-4 h-4" />
                        Add Admin
                    </x-button>
                </div>

                <div class="overflow-x-auto -mx-6">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Admin</th>
                                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Role</th>

                                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Status</th>
                                <th
                                    class="text-right text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">

                            @foreach ($admins as $admin)
                                <tr class="hover:bg-slate-50">

                                    {{-- ADMIN INFO --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">

                                            <div class="relative">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">

                                                    <span class="text-sm font-semibold text-indigo-600">
                                                        {{ substr($admin->name, 0, 1) }}
                                                    </span>
                                                </div>

                                                @if ($admin->status === 'active')
                                                    <span
                                                        class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full">
                                                    </span>
                                                @endif
                                            </div>

                                            <div>
                                                <p class="text-sm font-medium text-slate-900">
                                                    {{ $admin->name }}
                                                </p>

                                                <p class="text-xs text-slate-500">
                                                    {{ $admin->email }}
                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    {{-- ROLE --}}
                                    <td class="px-6 py-4">

                                        @if ($admin->role === 'superadmin')
                                            <x-badge type="danger">
                                                Super Admin
                                            </x-badge>
                                        @else
                                            <x-badge type="info">
                                                Admin
                                            </x-badge>
                                        @endif

                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-6 py-4">

                                        @if ($admin->status === 'active')
                                            <x-badge type="success" dot>
                                                Active
                                            </x-badge>
                                        @else
                                            <x-badge type="danger" dot>
                                                Suspended
                                            </x-badge>
                                        @endif

                                    </td>

                                    {{-- ACTION --}}
                                    <td class="px-6 py-4">

                                        <div class="flex items-center justify-end gap-2">

                                            {{-- SUPERADMIN LOCK --}}
                                            @if ($admin->role === 'superadmin')
                                                <div class="w-9 h-9 rounded-lg bg-red-100 flex items-center justify-center">

                                                    <x-icon name="lock" class="w-4 h-4 text-red-600" />
                                                </div>
                                            @else
                                                {{-- SUSPEND / ACTIVATE --}}
                                                <form method="POST"
                                                    action="{{ route('superadmin.admins.status', $admin->id) }}">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="p-2 rounded-lg transition-colors
                                                          {{ $admin->status === 'active' ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' }}">
                                                        @if ($admin->status === 'active')
                                                            <x-icon name="x" class="w-4 h-4" />
                                                        @else
                                                            <x-icon name="check" class="w-4 h-4" />
                                                        @endif
                                                    </button>
                                                </form>

                                                {{-- DELETE --}}
                                                <form method="POST"
                                                    action="{{ route('superadmin.admins.destroy', $admin->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Delete this admin?')"
                                                        class="p-2 rounded-lg text-red-600 hover:bg-red-50 transition-colors">
                                                        <x-icon name="trash" class="w-4 h-4" />
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Recent Activity -->
        <x-card>
            <h2 class="text-lg font-semibold text-slate-900 mb-6">Recent Activity</h2>

            <div class="space-y-4">
                @foreach ($activities as $activity)
                    <div class="flex items-start gap-3">

                        <div
                            class="w-8 h-8 bg-{{ $activity->color }}-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <x-icon :name="$activity->type" class="w-4 h-4 text-{{ $activity->color }}-600" />
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-slate-900">
                                {{ $activity->action }}
                            </p>

                            <p class="text-xs text-slate-500">
                                by {{ $activity->user_name ?? 'System' }}
                                · {{ $activity->created_at->diffForHumans() }}
                            </p>
                        </div>

                    </div>
                @endforeach
            </div>

            <a href="{{ route('admin.activity.index') }}"
                class="block mt-6 text-center text-sm font-medium text-blue-600 hover:text-blue-700">
                View all activity
            </a>
        </x-card>
    </div>

    <!-- Add Admin Modal -->
    <x-modal name="add-admin" title="Add New Admin" maxWidth="lg">
        <form action="{{ route('superadmin.admins.store') }}" method="POST">
            @csrf

            <x-input name="name" label="Full Name" placeholder="Enter full name" required />
            <x-input type="email" name="email" label="Email Address" placeholder="Enter email" required />
            <x-input type="password" name="password" label="Password" placeholder="Create password" required />

            <div class="space-y-1.5">
                <label for="role" class="block text-sm font-medium text-slate-700">Role</label>
                <select name="role" id="role"
                    class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-colors">
                    <option value="admin">Admin (Librarian)</option>
                    <option value="superadmin">Super Admin</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <x-button type="button" variant="outline" class="flex-1"
                    x-on:click="$dispatch('close-modal', 'add-admin')">
                    Cancel
                </x-button>
                <x-button type="submit" class="flex-1">Add Admin</x-button>
            </div>
        </form>
    </x-modal>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const labels = @json($labels);
                const stats = @json($stats);

                const ctx = document.getElementById('borrowingChart');

                if (!ctx) return;

                new Chart(ctx, {
                    type: 'bar',

                    data: {
                        labels: labels,

                        datasets: [{
                            label: 'Borrowings',
                            data: stats,

                            backgroundColor: '#2563eb',
                            hoverBackgroundColor: '#1d4ed8',

                            borderRadius: 14,
                            borderSkipped: false,

                            categoryPercentage: 0.7,
                            barPercentage: 0.7
                        }]
                    },

                    options: {
                        responsive: true,

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                padding: 12,
                                cornerRadius: 10
                            }
                        },

                        scales: {

                            x: {
                                grid: {
                                    display: false
                                },

                                ticks: {
                                    color: '#64748b'
                                }
                            },

                            y: {
                                beginAtZero: true,

                                ticks: {
                                    precision: 0,
                                    color: '#64748b'
                                },

                                grid: {
                                    color: '#e2e8f0'
                                }
                            }
                        },

                        animation: {
                            duration: 1200,
                            easing: 'easeOutQuart'
                        }
                    }
                });

            });
        </script>
    @endpush
@endsection
