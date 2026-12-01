<x-app-layout>
    <x-slot name="header">Daftar Peserta Bimbingan</x-slot>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200 text-sm">
                <thead>
                    <tr>
                        <th class="table-th">Nama</th>
                        <th class="table-th">NIM/NIS</th>
                        <th class="table-th">Asal Instansi</th>
                        <th class="table-th">Periode</th>
                        <th class="table-th">Status Hari Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($interns as $intern)
                        @php $att = $intern->user->attendances->first(); @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-neutral-900">{{ $intern->user->name }}</td>
                            <td class="px-4 py-3 text-neutral-600">{{ $intern->nim_nis }}</td>
                            <td class="px-4 py-3 text-neutral-600">{{ $intern->institution }} ({{ $intern->major }})</td>
                            <td class="px-4 py-3 text-neutral-500">{{ $intern->start_date->format('d/m/Y') }} - {{ $intern->end_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($att)
                                    <x-status-badge :status="$att->status" />
                                @else
                                    <x-status-badge status="Belum Absen" />
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <x-empty-state icon="users" title="Belum ada peserta bimbingan" description="Peserta akan muncul setelah ditugaskan oleh admin." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-neutral-100">{{ $interns->links() }}</div>
    </div>
</x-app-layout>
