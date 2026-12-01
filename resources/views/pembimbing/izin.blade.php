<x-app-layout>
    <x-slot name="header">Persetujuan Izin / Sakit</x-slot>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200 text-sm">
                <thead>
                    <tr>
                        <th class="table-th">Peserta</th>
                        <th class="table-th">Tanggal</th>
                        <th class="table-th">Jenis</th>
                        <th class="table-th">Alasan & Bukti</th>
                        <th class="table-th">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-neutral-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($leaveRequests as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-neutral-900">{{ $item->user->name }}</div>
                                <div class="text-xs text-neutral-500">{{ $item->user->intern?->institution }}</div>
                            </td>
                            <td class="px-4 py-3 text-neutral-700">
                                {{ $item->start_date->format('d/m/Y') }} - {{ $item->end_date->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3"><x-status-badge :status="$item->type" /></td>
                            <td class="px-4 py-3 text-neutral-600">
                                {{ $item->reason }}
                                @if ($item->attachment)
                                    <a href="{{ asset('storage/'.$item->attachment) }}" target="_blank" class="block text-xs text-neutral-900 underline mt-1">Lihat Lampiran</a>
                                @endif
                            </td>
                            <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                            <td class="px-4 py-3 text-right">
                                @if ($item->status === 'menunggu')
                                    <div class="inline-flex gap-2">
                                        <form method="POST" action="{{ route('pembimbing.izin.approve', $item) }}">
                                            @csrf
                                            <button type="submit" class="btn-primary px-3 py-1.5 text-xs">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('pembimbing.izin.reject', $item) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 border border-neutral-300 hover:bg-neutral-50 text-neutral-700 text-xs font-medium rounded-lg">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-neutral-400">Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state icon="leave" title="Belum ada pengajuan izin" description="Pengajuan dari peserta bimbingan akan tampil di sini." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-neutral-100">{{ $leaveRequests->links() }}</div>
    </div>
</x-app-layout>
