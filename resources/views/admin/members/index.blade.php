@extends('layouts.admin')

@section('title', 'Members Management')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Members Management</h1>
            <p class="text-slate-500 mt-1">Atur Member Perpustakaan Dan Akun Mereka</p>
        </div>

    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-card class="!p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Member</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $total_members }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <x-icon name="users" class="w-5 h-5 text-blue-600" />
                </div>
            </div>
        </x-card>
        <x-card class="!p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Peminjam Aktif</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $active_borrowers }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <x-icon name="book" class="w-5 h-5 text-emerald-600" />
                </div>
            </div>
        </x-card>
        <x-card class="!p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Dengan Keterlambatan</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $overdue_members }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                    <x-icon name="clock" class="w-5 h-5 text-red-600" />
                </div>
            </div>
        </x-card>
    </div>

    <!-- Filters -->
    <x-card class="mb-6">
        <form method="GET">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <x-icon name="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="cari berdasarkan nama, email, atau member kode\ID..."
                            class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 transition-colors">
                    </div>
                </div>

                <select name="status" onchange="this.form.submit()"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-sm">

                    <option value="">All Status</option>

                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>
                        Suspended
                    </option>
                </select>
        </form>
        </div>
    </x-card>

    <!-- Members Table -->
    <x-table>
        <x-slot:head>
            <tr>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Member</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Member ID</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Phone</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Books</th>
                <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Status</th>
                <th class="text-right text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-4">Aksi</th>
            </tr>
        </x-slot:head>



        @foreach ($members as $member)
            <tr>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-sm font-semibold text-blue-600">{{ substr($member->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ $member->name }}</p>
                            <p class="text-sm text-slate-500">{{ $member->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-slate-600 font-mono">{{ $member->memid }}</td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $member->phone }}</td>
                <td class="px-6 py-4 text-sm text-slate-600">{{ $member->borrowed_books_count }} borrowed</td>
                <td class="px-6 py-4">
                    @if ($member->status === 'active')
                        <x-badge type="success" dot>Aktif</x-badge>
                    @else
                        <x-badge type="danger" dot>Suspended</x-badge>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">

                        {{-- Suspend --}}
                        @if ($member->status === 'active')
                            <form action="{{ route('admin.members.suspend', $member) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="p-2 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                                    title="Suspend">

                                    <x-icon name="lock" class="w-4 h-4" />
                                </button>
                            </form>
                        @else
                            {{-- Activate --}}
                            <form action="{{ route('admin.members.activate', $member) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="p-2 rounded-lg text-green-500 hover:text-green-600 hover:bg-green-50 transition-colors"
                                    title="Activate">

                                    <x-icon name="check" class="w-4 h-4" />
                                </button>
                            </form>
                        @endif

                        {{-- hapus --}}
                        <form action="{{ route('admin.members.destroy', $member) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus member ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Delete">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>
            <div class="px-6 py-4">
                {{ $members->links() }}
            </div>
        </x-slot:pagination>
    </x-table>
@endsection
