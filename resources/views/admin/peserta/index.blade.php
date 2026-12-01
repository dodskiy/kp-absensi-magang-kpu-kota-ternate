<x-app-layout>
    <x-slot name="header">Data Peserta Magang</x-slot>

    <div class="space-y-5">
        <div class="card p-4 flex flex-wrap items-end gap-4">
            <form method="GET" action="{{ route('admin.peserta.index') }}" class="flex items-end gap-3 flex-1">
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, NIM, instansi…" class="rounded-lg border-neutral-300 text-sm w-56">
                </div>
                <button type="submit" class="btn-primary">Cari</button>
            </form>
            <button onclick="document.getElementById('modal-add-intern').classList.toggle('hidden')" class="btn-primary">
                + Tambah Peserta
            </button>
        </div>

        {{-- Add Intern Modal --}}
        <div id="modal-add-intern" class="hidden card p-6">
            <h3 class="text-base font-semibold text-neutral-900 mb-4">Tambah Peserta Magang Baru</h3>
            <form method="POST" action="{{ route('admin.peserta.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required value="{{ old('name') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Email</label>
                    <input type="email" name="email" required value="{{ old('email') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Username (opsional)</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">NIM / NIS</label>
                    <input type="text" name="nim_nis" required value="{{ old('nim_nis') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Asal Instansi / Kampus</label>
                    <input type="text" name="institution" required value="{{ old('institution') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Jurusan / Program Studi</label>
                    <input type="text" name="major" required value="{{ old('major') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">No. Telepon</label>
                    <input type="text" name="phone" required value="{{ old('phone') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Pembimbing</label>
                    <select name="supervisor_id" class="w-full rounded-lg border-neutral-300 text-sm">
                        <option value="">— Belum ditentukan —</option>
                        @foreach ($supervisors as $sv)
                            <option value="{{ $sv->id }}">{{ $sv->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" required value="{{ old('start_date') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_date" required value="{{ old('end_date') }}" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Password Awal</label>
                    <input type="password" name="password" required minlength="6" value="" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary">Simpan Peserta</button>
                </div>
            </form>
        </div>

        {{-- Interns Table --}}
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-sm">
                    <thead>
                        <tr>
                            <th class="table-th">Nama</th>
                            <th class="table-th">NIM/NIS</th>
                            <th class="table-th">Instansi</th>
                            <th class="table-th">Pembimbing</th>
                            <th class="table-th">Periode</th>
                            <th class="table-th">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-neutral-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($interns as $intern)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $intern->user->name }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $intern->nim_nis }}</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $intern->institution }} ({{ $intern->major }})</td>
                                <td class="px-4 py-3 text-neutral-600">{{ $intern->supervisor?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-500 text-xs">{{ $intern->start_date->format('d/m/Y') }} - {{ $intern->end_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$intern->user->is_active ? 'Aktif' : 'Nonaktif'" />
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.peserta.destroy', $intern) }}" onsubmit="return confirm('Hapus peserta dan akun login-nya?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger px-2.5 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-empty-state icon="intern" title="Belum ada peserta magang" description="Tambahkan peserta untuk mulai mencatat absensi." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-neutral-100">{{ $interns->links() }}</div>
        </div>
    </div>
</x-app-layout>
