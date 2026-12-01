@props(['items' => [], 'title' => 'Distribusi Kehadiran', 'description' => null])

@php
    $total = collect($items)->sum('value');
    $pct = fn ($value) => $total > 0 ? round(($value / $total) * 100, 1) : 0;
    $summary = collect($items)->map(fn ($item) => $item['label'].': '.$item['value'])->implode(', ');
@endphp

<div {{ $attributes->merge(['class' => 'card p-6']) }}>
    <div class="flex items-start justify-between gap-4">
        <div>
            <h2 class="font-display text-base font-semibold text-neutral-900">{{ $title }}</h2>
            @if ($description)
                <p class="mt-1 text-xs text-neutral-500">{{ $description }}</p>
            @endif
        </div>
        <span class="shrink-0 rounded-full border border-neutral-200 px-2.5 py-1 text-[11px] font-semibold text-neutral-600">{{ $total }} total</span>
    </div>

    @if ($total > 0)
        <div class="seg-bar mt-6" role="img" aria-label="{{ $summary }}">
            @foreach ($items as $item)
                @if ($item['value'] > 0)
                    <span class="seg {{ $item['class'] }}" style="width: {{ $pct($item['value']) }}%"></span>
                @endif
            @endforeach
        </div>

        <dl class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach ($items as $item)
                <div class="rounded-xl border border-neutral-100 bg-neutral-50/60 px-3 py-2.5">
                    <dt class="flex items-center gap-1.5 text-[11px] font-medium text-neutral-500">
                        <span class="h-1.5 w-1.5 rounded-full {{ $item['class'] }}"></span>
                        {{ $item['label'] }}
                    </dt>
                    <dd class="mt-1 font-display text-lg font-semibold text-neutral-900">{{ $item['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    @else
        <div class="mt-5 flex items-center gap-3 rounded-xl border border-dashed border-neutral-200 bg-neutral-50/60 px-4 py-5 text-sm text-neutral-500">
            <x-nav-icon name="calendar" class="h-5 w-5 text-neutral-400" />
            Belum ada data kehadiran untuk periode ini.
        </div>
    @endif
</div>
