<x-app-layout>
    <x-slot name="header">Rekap & Ekspor Laporan Kehadiran</x-slot>

    <div class="space-y-5">
        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="card p-4 flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Peserta</label>
                <select name="user_id" class="rounded-lg border-neutral-300 text-sm">
                    <option value="">Semua</option>
                    @foreach ($pesertaList as $p)
                        <option value="{{ $p->id }}" @selected(request('user_id') == $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Status</label>
                <select name="status" class="rounded-lg border-neutral-300 text-sm">
                    <option value="">Semua</option>
                    @foreach (['hadir', 'terlambat', 'izin', 'sakit', 'alpha'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-600 mb-1">Instansi Asal</label>
                <select name="institution" class="rounded-lg border-neutral-300 text-sm">
                    <option value="">Semua</option>
                    @foreach ($institutions as $inst)
                        <option value="{{ $inst }}" @selected(request('institution') === $inst)>{{ $inst }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn-secondary">Reset</a>
            </div>
        </form>

        {{-- Export Buttons --}}
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="btn-secondary" target="_blank">
                <x-nav-icon name="file" class="h-4 w-4" />
                Ekspor PDF
            </a>
            <a href="{{ route('admin.laporan.excel', request()->query()) }}" class="btn-secondary">
                <x-nav-icon name="download" class="h-4 w-4" />
                Ekspor Excel
            </a>
            <button onclick="document.getElementById('modal-koreksi').classList.toggle('hidden')" class="btn-secondary">
                <x-nav-icon name="pencil" class="h-4 w-4" />
                Koreksi Manual
            </button>
        </div>

        {{-- Correction Modal --}}
        <div id="modal-koreksi" class="hidden card p-6">
            <h3 class="text-base font-semibold text-neutral-900 mb-4">Koreksi Absensi Manual</h3>
            <form method="POST" action="{{ route('admin.laporan.koreksi') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Peserta</label>
                    <select name="user_id" required class="w-full rounded-lg border-neutral-300 text-sm">
                        <option value="">Pilih peserta</option>
                        @foreach ($pesertaList as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Tanggal</label>
                    <input type="date" name="date" required class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Status</label>
                    <select name="status" required class="w-full rounded-lg border-neutral-300 text-sm">
                        @foreach (['hadir', 'terlambat', 'izin', 'sakit', 'alpha'] as $s)
                            <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Jam Masuk (opsional)</label>
                    <input type="time" name="check_in" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Jam Pulang (opsional)</label>
                    <input type="time" name="check_out" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Alasan Koreksi (wajib)</label>
                    <input type="text" name="note" required maxlength="500" placeholder="Alasan koreksi manual…" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                    <button type="submit" class="btn-primary">Simpan Koreksi</button>
                </div>
            </form>
        </div>

        {{-- Data Table --}}
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-sm">
                    <thead>
                        <tr>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Nama</th>
                            <th class="table-th">Instansi</th>
                            <th class="table-th">Masuk</th>
                            <th class="table-th">Pulang</th>
                            <th class="table-th">Status</th>
                            <th class="table-th">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($attendances as $row)
                            <tr>
                                <td class="px-4 py-3 text-neutral-900">{{ $row->date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $row->user->name }}</td>
                                <td class="px-4 py-3 text-neutral-500 text-xs">{{ $row->user->intern?->institution ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $row->check_in ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $row->check_out ?? '-' }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$row->status" /></td>
                                <td class="px-4 py-3 text-neutral-500 text-xs">{{ $row->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-empty-state icon="report" title="Tidak ada data absensi" description="Tidak ada data yang cocok dengan filter yang dipilih." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-neutral-100">{{ $attendances->links() }}</div>
        </div>
    </div>
</x-app-layout>
