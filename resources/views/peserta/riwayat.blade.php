<x-app-layout>
    <x-slot name="header">Riwayat Absensi</x-slot>

    <div class="space-y-5">
        <form method="GET" action="{{ route('peserta.riwayat') }}" class="card p-4 flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Bulan</label>
                <input type="month" name="month" value="{{ $month }}" class="rounded-lg border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Atau Tanggal Spesifik</label>
                <input type="date" name="date" value="{{ $date }}" class="rounded-lg border-neutral-300 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('peserta.riwayat') }}" class="btn-secondary">Reset</a>
            </div>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-sm">
                    <thead class="bg-white">
                        <tr>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Masuk</th>
                            <th class="table-th">Pulang</th>
                            <th class="table-th">Status</th>
                            <th class="table-th">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($attendances as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $row->date->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $row->check_in ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $row->check_out ?? '-' }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$row->status" /></td>
                                <td class="px-4 py-3 text-neutral-500">{{ $row->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-empty-state icon="history" title="Belum ada data absensi" description="Tidak ada catatan pada periode yang dipilih." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-neutral-100">{{ $attendances->links() }}</div>
        </div>
    </div>
</x-app-layout>
