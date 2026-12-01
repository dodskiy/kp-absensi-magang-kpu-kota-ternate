<x-app-layout>
    <x-slot name="header">Kelola Pengguna</x-slot>

    <div class="space-y-5">
        {{-- Filter & Search --}}
        <div class="card p-4 flex flex-wrap items-end gap-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3 flex-1">
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, email, username…" class="rounded-lg border-neutral-300 text-sm w-48">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Role</label>
                    <select name="role" class="rounded-lg border-neutral-300 text-sm">
                        <option value="">Semua</option>
                        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                        <option value="pembimbing" @selected(request('role') === 'pembimbing')>Pembimbing</option>
                        <option value="peserta" @selected(request('role') === 'peserta')>Peserta</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Filter</button>
            </form>
            <button onclick="document.getElementById('modal-add-user').classList.toggle('hidden')" class="btn-primary">
                + Tambah Pengguna
            </button>
        </div>

        {{-- Add User Modal --}}
        <div id="modal-add-user" class="hidden card p-6">
            <h3 class="text-base font-semibold text-neutral-900 mb-4">Tambah Pengguna Baru</h3>
            <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Username (opsional)</label>
                    <input type="text" name="username" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Role</label>
                    <select name="role" required class="w-full rounded-lg border-neutral-300 text-sm">
                        <option value="peserta">Peserta</option>
                        <option value="pembimbing">Pembimbing</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-600 mb-1">Password</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-lg border-neutral-300 text-sm">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>

        {{-- Users Table --}}
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-neutral-200 text-sm">
                    <thead>
                        <tr>
                            <th class="table-th">Nama</th>
                            <th class="table-th">Email / Username</th>
                            <th class="table-th">Role</th>
                            <th class="table-th">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-neutral-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($users as $u)
                            <tr>
                                <td class="px-4 py-3 font-medium text-neutral-900">{{ $u->name }}</td>
                                <td class="px-4 py-3 text-neutral-600">
                                    {{ $u->email }}
                                    @if ($u->username)
                                        <span class="block text-xs text-neutral-400">{{ $u->username }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 capitalize text-neutral-700">{{ $u->role }}</td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$u->is_active ? 'Aktif' : 'Nonaktif'" />
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex gap-1.5">
                                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-secondary px-2.5 py-1.5 text-xs">
                                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reset-password', $u) }}" class="inline-flex gap-1" onsubmit="return confirm('Reset password?')">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="new_password" value="password123">
                                            <button type="submit" class="btn-secondary px-2.5 py-1.5 text-xs">Reset PW</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-danger px-2.5 py-1.5 text-xs">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state icon="users" title="Tidak ada pengguna" description="Ubah filter atau tambahkan pengguna baru." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-neutral-100">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
