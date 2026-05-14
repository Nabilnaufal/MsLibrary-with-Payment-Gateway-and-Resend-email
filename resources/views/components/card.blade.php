@props([
    'padding' => true,
    'hover' => false,
])

<div {{ $attributes->merge([
    'class' => 'bg-white rounded-2xl border border-slate-200 shadow-sm ' . 
               ($padding ? 'p-6' : '') . ' ' .
               ($hover ? 'hover:shadow-md hover:border-slate-300 transition-all duration-200' : '')
]) }}>
    {{ $slot }}
</div>
