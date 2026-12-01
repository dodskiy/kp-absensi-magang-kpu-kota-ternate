@props(['status'])

@php
    $value = strtolower((string) $status);

    $classes = match ($value) {
        'hadir', 'disetujui', 'aktif' => 'border-neutral-900 bg-white text-neutral-900',
        'terlambat', 'menunggu' => 'border-neutral-400 bg-white text-neutral-700',
        'izin', 'sakit' => 'border-neutral-300 bg-neutral-50 text-neutral-600',
        'alpha', 'ditolak', 'nonaktif' => 'border-neutral-200 bg-neutral-100 text-neutral-500',
        default => 'border-neutral-200 bg-white text-neutral-500',
    };

    $dot = match ($value) {
        'hadir', 'disetujui', 'aktif' => 'bg-neutral-900',
        'terlambat', 'menunggu' => 'bg-neutral-500',
        'izin', 'sakit' => 'bg-neutral-400',
        'alpha', 'ditolak', 'nonaktif' => 'bg-neutral-300',
        default => 'bg-neutral-300',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ ucfirst((string) $status) }}
</span>
