@props(['name' => '', 'size' => 'h-9 w-9', 'text' => 'text-xs'])

@php
    $initials = collect(explode(' ', (string) $name))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<span {{ $attributes->merge(['class' => "flex {$size} shrink-0 items-center justify-center rounded-full bg-neutral-900 {$text} font-semibold text-white"]) }}>
    {{ $initials ?: '?' }}
</span>
