@props([
    'type' => 'default',
    'size' => 'md',
    'dot' => false,
])

@php
    $typeClasses = [
        'default' => 'bg-slate-100 text-slate-700',
        'success' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        'warning' => 'bg-amber-50 text-amber-700 border border-amber-200',
        'danger' => 'bg-red-50 text-red-700 border border-red-200',
        'info' => 'bg-blue-50 text-blue-700 border border-blue-200',
        'primary' => 'bg-blue-600 text-white',
    ];
    
    $sizeClasses = [
        'sm' => 'px-2 py-0.5 text-xs',
        'md' => 'px-2.5 py-1 text-xs',
        'lg' => 'px-3 py-1.5 text-sm',
    ];
    
    $dotColors = [
        'default' => 'bg-slate-500',
        'success' => 'bg-emerald-500',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-red-500',
        'info' => 'bg-blue-500',
        'primary' => 'bg-white',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1.5 font-medium rounded-full ' . 
               ($typeClasses[$type] ?? $typeClasses['default']) . ' ' .
               ($sizeClasses[$size] ?? $sizeClasses['md'])
]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotColors[$type] ?? $dotColors['default'] }}"></span>
    @endif
    {{ $slot }}
</span>
