@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-4 py-3 text-sm font-bold bg-pm-accent text-pm-dark rounded-xl shadow-lg shadow-pm-accent/30 transition duration-200'
            : 'flex items-center px-4 py-3 text-sm font-medium text-white hover:bg-white/20 hover:text-white rounded-xl transition duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>