<x-app-layout>
    <x-slot name="header">Rekap Kehadiran Peserta Bimbingan</x-slot>

    <div class="space-y-5">
        <form method="GET" action="{{ route('pembimbing.rekap') }}" class="card p-4 flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Bulan</label>
                <input type="month" name="month" value="{{ $month }}" class="rounded-lg border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Peserta</label>
                <select name="user_id" class="rounded-lg border-neutral-300 text-sm">
                    <option value="">Semua Peserta</option>
                    @foreach ($internList as $intern)
                        <option value="{{ $intern->user_id }}" @selected($selectedUserId == $intern->user_id)>{{ $intern->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">Tampilkan</button>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-sm">
                    <thead>
                        <tr>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Nama</th>
                            <th class="table-th">Masuk</th>
                            <th class="table-th">Pulang</th>
                            <th class="table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($attendances as $row)
                            <tr>
                                <td class="px-4 py-3 text-neutral-900">{{ $row->date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $row->user->name }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $row->check_in ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $row->check_out ?? '-' }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$row->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-empty-state icon="report" title="Tidak ada data kehadiran" description="Belum ada absensi pada periode ini." />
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
