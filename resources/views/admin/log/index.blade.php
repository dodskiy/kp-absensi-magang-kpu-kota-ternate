<x-app-layout>
    <x-slot name="header">Log Aktivitas Sistem</x-slot>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-neutral-200 text-sm">
                <thead>
                    <tr>
                        <th class="table-th">Waktu</th>
                        <th class="table-th">Pengguna</th>
                        <th class="table-th">Aksi</th>
                        <th class="table-th">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4 py-3 text-neutral-500 text-xs whitespace-nowrap">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 font-medium text-neutral-900">{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td class="px-4 py-3 text-neutral-700">{{ $log->action }}</td>
                            <td class="px-4 py-3 text-neutral-600">{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-empty-state icon="log" title="Belum ada log aktivitas" description="Aktivitas pengguna akan tercatat di sini." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-neutral-100">{{ $logs->links() }}</div>
    </div>
</x-app-layout>
