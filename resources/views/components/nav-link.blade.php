
@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'inline-flex items-center px-3 py-2 text-sm font-semibold text-slate-900 border-b-2 border-slate-900 transition duration-150 ease-in-out'
        : 'inline-flex items-center px-3 py-2 text-sm font-medium text-slate-600 border-b-2 border-transparent hover:text-slate-900 hover:border-slate-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
