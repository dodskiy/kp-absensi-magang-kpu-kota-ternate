<x-app-layout>
    <x-slot name="header">Hari Libur</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-neutral-900 mb-4">Tambah Hari Libur</h2>
            <form method="POST" action="{{ route('admin.hari-libur.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Tanggal</label>
                    <input type="date" name="date" required class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Keterangan</label>
                    <input type="text" name="description" required maxlength="150" placeholder="Contoh: Hari Kemerdekaan RI" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <button type="submit" class="btn-primary w-full py-2.5">Tambah</button>
            </form>
        </div>

        <div class="lg:col-span-2 card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-sm">
                    <thead>
                        <tr>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Keterangan</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-neutral-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($holidays as $h)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $h->date->translatedFormat('d F Y') }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $h->description }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.hari-libur.destroy', $h) }}" onsubmit="return confirm('Hapus hari libur ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger px-2.5 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><x-empty-state icon="holiday" title="Belum ada hari libur" description="Tambahkan tanggal libur agar absensi tidak dihitung." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-neutral-100">{{ $holidays->links() }}</div>
        </div>
    </div>
</x-app-layout>
