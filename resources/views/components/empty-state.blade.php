@props(['icon' => 'dot', 'title' => 'Belum ada data', 'description' => null])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-neutral-200 bg-white text-neutral-400">
        <x-nav-icon :name="$icon" class="h-5 w-5" />
    </span>
    <p class="mt-3 text-sm font-medium text-neutral-700">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 text-xs text-neutral-500">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
