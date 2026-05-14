@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Activity Log</h1>
            <p class="text-slate-500 mt-1">Track all system activities and changes</p>
        </div>
        <div class="flex gap-3">
            <select
                class="px-4 py-2.5 rounded-xl border border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-sm bg-white">
                <option value="">All Activities</option>
                <option value="book">Books</option>
                <option value="member">Members</option>
                <option value="borrowing">Borrowings</option>
                <option value="user">Users</option>
            </select>
            <x-button variant="outline">
                <x-icon name="download" class="w-4 h-4" />
                Export
            </x-button>
        </div>
    </div>

    <!-- Activity Timeline -->
    <x-card>
        <div class="space-y-6">

            @foreach ($activities as $index => $activity)
                <div class="flex gap-4 {{ $index !== count($activities) - 1 ? 'pb-6 border-b border-slate-100' : '' }}">
                    <!-- Icon -->
                    <div
                        class="w-10 h-10 bg-{{ $activity['color'] }}-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        @switch($activity['type'])
                            @case('book')
                                <x-icon name="book" class="w-5 h-5 text-{{ $activity['color'] }}-600" />
                            @break

                            @case('member')
                                <x-icon name="user" class="w-5 h-5 text-{{ $activity['color'] }}-600" />
                            @break

                            @case('borrowing')
                                <x-icon name="exchange" class="w-5 h-5 text-{{ $activity['color'] }}-600" />
                            @break

                            @case('system')
                                <x-icon name="mail" class="w-5 h-5 text-{{ $activity['color'] }}-600" />
                            @break

                            @case('category')
                                <x-icon name="folder" class="w-5 h-5 text-{{ $activity['color'] }}-600" />
                            @break

                            @case('settings')
                                <x-icon name="settings" class="w-5 h-5 text-{{ $activity['color'] }}-600" />
                            @break

                            @default
                                <x-icon name="activity" class="w-5 h-5 text-{{ $activity['color'] }}-600" />
                        @endswitch
                    </div>

                    <!-- Content -->
                    <div class="flex-1">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $activity['action'] }}</p>
                                <p class="text-sm text-slate-500 mt-0.5">{{ $activity['description'] }}</p>
                            </div>
                            <span class="text-xs text-slate-400 flex-shrink-0 ml-4">{{ $activity['time'] }}</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-2">by {{ $activity->user_name }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Load More -->
        <div class="mt-8 text-center">
            <x-button variant="outline">
                Load More Activities
            </x-button>
        </div>
    </x-card>
@endsection
