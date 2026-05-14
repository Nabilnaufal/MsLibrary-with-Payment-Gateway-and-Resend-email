@props(['active'])

@php
    $classes =
        $active ?? false
            ? 'flex items-center gap-3 w-full px-4 py-3 rounded-xl bg-blue-50 text-blue-600 font-medium'
            : 'flex items-center gap-3 w-full px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
