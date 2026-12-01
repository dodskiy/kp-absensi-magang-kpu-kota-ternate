<x-app-layout>
    <x-slot name="header">Logbook Kegiatan Harian</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-neutral-900 mb-4">Isi Logbook</h2>
            <form method="POST" action="{{ route('peserta.logbook.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Tanggal</label>
                    <input type="date" name="date" required value="{{ old('date', now()->toDateString()) }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Kegiatan Hari Ini</label>
                    <textarea name="activity" rows="5" required class="w-full rounded-lg border-neutral-300 text-sm" placeholder="Uraikan kegiatan yang dilakukan...">{{ old('activity', $todayLogbook?->activity) }}</textarea>
                </div>
                <button type="submit" class="btn-primary w-full py-2.5">
                    Simpan Logbook
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 card overflow-hidden">
            <div class="px-6 py-4 border-b border-neutral-200">
                <h2 class="text-base font-semibold text-neutral-900">Riwayat Logbook</h2>
            </div>
            <div class="divide-y divide-neutral-100">
                @forelse ($logbooks as $log)
                    <div class="p-5 space-y-2">
                        <div class="text-xs font-semibold text-neutral-500">{{ $log->date->translatedFormat('l, d F Y') }}</div>
                        <p class="text-sm text-neutral-800 whitespace-pre-line">{{ $log->activity }}</p>
                        @if ($log->supervisor_note)
                            <div class="rounded-lg bg-neutral-50 border border-neutral-200 p-3 text-xs text-neutral-700">
                                <span class="font-semibold">Catatan Pembimbing:</span> {{ $log->supervisor_note }}
                            </div>
                        @endif
                    </div>
                @empty
                    <x-empty-state icon="book" title="Belum ada catatan logbook" description="Simpan kegiatan harian Anda melalui formulir di samping." />
                @endforelse
            </div>
            <div class="px-4 py-3 border-t border-neutral-100">{{ $logbooks->links() }}</div>
        </div>
    </div>
</x-app-layout>
