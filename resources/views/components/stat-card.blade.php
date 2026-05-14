@props([
    'title',
    'value',
    'icon' => null,
    'trend' => null,
    'trendUp' => true,
    'color' => 'blue',
])

@php
    $colorClasses = [
        'blue' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'icon' => 'bg-blue-100'],
        'green' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'icon' => 'bg-emerald-100'],
        'yellow' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'icon' => 'bg-amber-100'],
        'red' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'icon' => 'bg-red-100'],
        'purple' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'icon' => 'bg-indigo-100'],
    ];
    $colors = $colorClasses[$color] ?? $colorClasses['blue'];
@endphp

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-slate-500">{{ $title }}</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $value }}</p>
            @if($trend)
                <div class="flex items-center gap-1 mt-2">
                    @if($trendUp)
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        <span class="text-sm font-medium text-emerald-600">{{ $trend }}</span>
                    @else
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                        </svg>
                        <span class="text-sm font-medium text-red-600">{{ $trend }}</span>
                    @endif
                    <span class="text-sm text-slate-400">vs last month</span>
                </div>
            @endif
        </div>
        @if($icon)
            <div class="{{ $colors['icon'] }} p-3 rounded-xl">
                <x-icon :name="$icon" class="w-6 h-6 {{ $colors['text'] }}" />
            </div>
        @endif
    </div>
</div>
