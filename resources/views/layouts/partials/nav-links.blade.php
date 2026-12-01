@php
    $user = auth()->user();
    $linkClass = fn (bool $active) => $active
        ? 'group flex items-center gap-3 rounded-xl bg-neutral-900 px-3 py-2.5 text-sm font-semibold text-white transition'
        : 'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-neutral-600 transition hover:bg-neutral-100 hover:text-neutral-900';
    $iconClass = fn (bool $active) => $active ? 'text-white' : 'text-neutral-400 group-hover:text-neutral-700';
@endphp

@if ($user->isPeserta())
    <a href="{{ route('peserta.dashboard') }}" class="{{ $linkClass(request()->routeIs('peserta.dashboard')) }}">
        <x-nav-icon name="dashboard" class="h-5 w-5 {{ $iconClass(request()->routeIs('peserta.dashboard')) }}" />
        <span>Dashboard</span>
    </a>
    <a href="{{ route('peserta.absensi') }}" class="{{ $linkClass(request()->routeIs('peserta.absensi')) }}">
        <x-nav-icon name="calendar" class="h-5 w-5 {{ $iconClass(request()->routeIs('peserta.absensi')) }}" />
        <span>Absensi Harian</span>
    </a>
    <a href="{{ route('peserta.riwayat') }}" class="{{ $linkClass(request()->routeIs('peserta.riwayat')) }}">
        <x-nav-icon name="history" class="h-5 w-5 {{ $iconClass(request()->routeIs('peserta.riwayat')) }}" />
        <span>Riwayat Absensi</span>
    </a>
    <a href="{{ route('peserta.izin') }}" class="{{ $linkClass(request()->routeIs('peserta.izin')) }}">
        <x-nav-icon name="leave" class="h-5 w-5 {{ $iconClass(request()->routeIs('peserta.izin')) }}" />
        <span>Pengajuan Izin / Sakit</span>
    </a>
    <a href="{{ route('peserta.logbook') }}" class="{{ $linkClass(request()->routeIs('peserta.logbook')) }}">
        <x-nav-icon name="book" class="h-5 w-5 {{ $iconClass(request()->routeIs('peserta.logbook')) }}" />
        <span>Logbook Kegiatan</span>
    </a>
@elseif ($user->isPembimbing())
    <a href="{{ route('pembimbing.dashboard') }}" class="{{ $linkClass(request()->routeIs('pembimbing.dashboard')) }}">
        <x-nav-icon name="dashboard" class="h-5 w-5 {{ $iconClass(request()->routeIs('pembimbing.dashboard')) }}" />
        <span>Dashboard</span>
    </a>
    <a href="{{ route('pembimbing.peserta') }}" class="{{ $linkClass(request()->routeIs('pembimbing.peserta')) }}">
        <x-nav-icon name="users" class="h-5 w-5 {{ $iconClass(request()->routeIs('pembimbing.peserta')) }}" />
        <span>Peserta Bimbingan</span>
    </a>
    <a href="{{ route('pembimbing.izin') }}" class="{{ $linkClass(request()->routeIs('pembimbing.izin')) }}">
        <x-nav-icon name="leave" class="h-5 w-5 {{ $iconClass(request()->routeIs('pembimbing.izin')) }}" />
        <span>Persetujuan Izin / Sakit</span>
    </a>
    <a href="{{ route('pembimbing.rekap') }}" class="{{ $linkClass(request()->routeIs('pembimbing.rekap')) }}">
        <x-nav-icon name="report" class="h-5 w-5 {{ $iconClass(request()->routeIs('pembimbing.rekap')) }}" />
        <span>Rekap Kehadiran</span>
    </a>
    <a href="{{ route('pembimbing.logbook') }}" class="{{ $linkClass(request()->routeIs('pembimbing.logbook')) }}">
        <x-nav-icon name="book" class="h-5 w-5 {{ $iconClass(request()->routeIs('pembimbing.logbook')) }}" />
        <span>Logbook Peserta</span>
    </a>
@elseif ($user->isAdmin())
    <a href="{{ route('admin.dashboard') }}" class="{{ $linkClass(request()->routeIs('admin.dashboard')) }}">
        <x-nav-icon name="dashboard" class="h-5 w-5 {{ $iconClass(request()->routeIs('admin.dashboard')) }}" />
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users.index') }}" class="{{ $linkClass(request()->routeIs('admin.users.*')) }}">
        <x-nav-icon name="users" class="h-5 w-5 {{ $iconClass(request()->routeIs('admin.users.*')) }}" />
        <span>Kelola Pengguna</span>
    </a>
    <a href="{{ route('admin.peserta.index') }}" class="{{ $linkClass(request()->routeIs('admin.peserta.*')) }}">
        <x-nav-icon name="intern" class="h-5 w-5 {{ $iconClass(request()->routeIs('admin.peserta.*')) }}" />
        <span>Data Peserta Magang</span>
    </a>
    <a href="{{ route('admin.pengaturan.index') }}" class="{{ $linkClass(request()->routeIs('admin.pengaturan.*')) }}">
        <x-nav-icon name="settings" class="h-5 w-5 {{ $iconClass(request()->routeIs('admin.pengaturan.*')) }}" />
        <span>Pengaturan Jam &amp; Lokasi</span>
    </a>
    <a href="{{ route('admin.hari-libur.index') }}" class="{{ $linkClass(request()->routeIs('admin.hari-libur.*')) }}">
        <x-nav-icon name="holiday" class="h-5 w-5 {{ $iconClass(request()->routeIs('admin.hari-libur.*')) }}" />
        <span>Hari Libur</span>
    </a>
    <a href="{{ route('admin.laporan.index') }}" class="{{ $linkClass(request()->routeIs('admin.laporan.*')) }}">
        <x-nav-icon name="report" class="h-5 w-5 {{ $iconClass(request()->routeIs('admin.laporan.*')) }}" />
        <span>Rekap &amp; Ekspor Laporan</span>
    </a>
    <a href="{{ route('admin.log.index') }}" class="{{ $linkClass(request()->routeIs('admin.log.*')) }}">
        <x-nav-icon name="log" class="h-5 w-5 {{ $iconClass(request()->routeIs('admin.log.*')) }}" />
        <span>Log Aktivitas</span>
    </a>
@endif
