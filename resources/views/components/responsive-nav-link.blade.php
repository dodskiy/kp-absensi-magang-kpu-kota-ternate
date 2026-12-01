@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-2 border-neutral-900 bg-neutral-100 py-2 pe-4 ps-3 text-start text-base font-medium text-neutral-900 transition focus:outline-none'
            : 'block w-full border-l-2 border-transparent py-2 pe-4 ps-3 text-start text-base font-medium text-neutral-600 transition hover:border-neutral-300 hover:bg-neutral-50 hover:text-neutral-900 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
