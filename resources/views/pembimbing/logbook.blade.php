<x-app-layout>
    <x-slot name="header">Logbook Peserta Bimbingan</x-slot>

    <div class="card divide-y divide-neutral-100">
        @forelse ($logbooks as $log)
            <div class="p-6 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="font-semibold text-neutral-900">{{ $log->user->name }}</span>
                        <span class="text-xs text-neutral-500 ml-2">{{ $log->user->intern?->institution }}</span>
                    </div>
                    <span class="text-xs text-neutral-500">{{ $log->date->translatedFormat('l, d F Y') }}</span>
                </div>
                <p class="text-sm text-neutral-800 whitespace-pre-line">{{ $log->activity }}</p>

                <form method="POST" action="{{ route('pembimbing.logbook.note', $log) }}" class="flex flex-col sm:flex-row gap-2 pt-2">
                    @csrf
                    <input type="text" name="supervisor_note" value="{{ $log->supervisor_note }}" placeholder="Tulis catatan pembimbing..."
                        class="flex-1 rounded-lg border-neutral-300 text-sm">
                    <button type="submit" class="btn-primary px-3 py-1.5 text-xs">
                        Simpan Catatan
                    </button>
                </form>
            </div>
        @empty
            <div class="p-4">
                <x-empty-state icon="book" title="Belum ada logbook" description="Logbook peserta bimbingan akan tampil di sini." />
            </div>
        @endforelse
        <div class="px-6 py-3">{{ $logbooks->links() }}</div>
    </div>
</x-app-layout>
