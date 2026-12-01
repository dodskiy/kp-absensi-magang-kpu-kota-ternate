<x-app-layout>
    <x-slot name="header">Pengajuan Izin / Sakit</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-neutral-900 mb-4">Ajukan Izin / Sakit</h2>
            <form method="POST" action="{{ route('peserta.izin.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Jenis</label>
                    <select name="type" required class="w-full rounded-lg border-neutral-300 text-sm">
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" required value="{{ old('start_date', now()->toDateString()) }}" class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" required value="{{ old('end_date', now()->toDateString()) }}" class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Alasan</label>
                    <textarea name="reason" rows="3" required class="w-full rounded-lg border-neutral-300 text-sm" placeholder="Tuliskan alasan izin/sakit...">{{ old('reason') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Lampiran Bukti (JPG/PNG/PDF, maks 2MB)</label>
                    <div x-data="{ fileName: '' }" class="flex flex-wrap items-center gap-3">
                        <label class="btn-secondary cursor-pointer">
                            <x-nav-icon name="file" class="h-4 w-4" />
                            <span>Pilih file</span>
                            <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="sr-only"
                                @change="fileName = $event.target.files.length ? $event.target.files[0].name : ''">
                        </label>
                        <span class="truncate text-xs text-neutral-500" x-text="fileName || 'Belum ada file dipilih'">Belum ada file dipilih</span>
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full py-2.5">
                    Kirim Pengajuan
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 card overflow-hidden">
            <div class="px-6 py-4 border-b border-neutral-200">
                <h2 class="text-base font-semibold text-neutral-900">Daftar Pengajuan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-sm">
                    <thead>
                        <tr>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Jenis</th>
                            <th class="table-th">Alasan</th>
                            <th class="table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($leaveRequests as $item)
                            <tr>
                                <td class="px-4 py-3 text-neutral-900">
                                    {{ $item->start_date->format('d/m/Y') }}
                                    @if ($item->start_date->ne($item->end_date))
                                        - {{ $item->end_date->format('d/m/Y') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3"><x-status-badge :status="$item->type" /></td>
                                <td class="px-4 py-3 text-neutral-600">
                                    {{ $item->reason }}
                                    @if ($item->attachment)
                                        <a href="{{ asset('storage/'.$item->attachment) }}" target="_blank" class="block text-xs text-neutral-900 underline mt-1">Lihat Lampiran</a>
                                    @endif
                                </td>
                                <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <x-empty-state icon="leave" title="Belum ada pengajuan" description="Pengajuan izin atau sakit yang Anda kirim akan tampil di sini." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-neutral-100">{{ $leaveRequests->links() }}</div>
        </div>
    </div>
</x-app-layout>
