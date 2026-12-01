@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-medium text-neutral-600']) }}>
    {{ $value ?? $slot }}
</label>
