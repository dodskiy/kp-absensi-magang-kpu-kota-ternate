@props(['icon' => 'dot', 'label', 'value', 'hint' => null])

<div {{ $attributes->merge(['class' => 'stat-card group']) }}>
    <div class="flex items-start justify-between gap-3">
        <span class="icon-tile">
            <x-nav-icon :name="$icon" class="h-5 w-5" />
        </span>
        @if ($hint)
            <span class="rounded-full border border-neutral-200 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-neutral-500">{{ $hint }}</span>
        @endif
    </div>

    <p class="stat-label mt-4">{{ $label }}</p>
    <p class="stat-value">{{ $value }}</p>

    @if ($slot->isNotEmpty())
        <div class="mt-1 text-xs text-neutral-500">{{ $slot }}</div>
    @endif
</div>
