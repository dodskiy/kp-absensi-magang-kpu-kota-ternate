@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'text-sm font-medium text-neutral-700']) }}>
        {{ $status }}
    </div>
@endif
