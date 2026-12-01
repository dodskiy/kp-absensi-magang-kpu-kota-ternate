@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-neutral-900 px-1 pt-1 text-sm font-medium leading-5 text-neutral-900 transition focus:outline-none focus:border-neutral-900'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-neutral-500 transition hover:border-neutral-300 hover:text-neutral-800 focus:outline-none focus:border-neutral-300 focus:text-neutral-800';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
