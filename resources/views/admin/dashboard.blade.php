<x-app-layout>
    <x-slot name="header">Dashboard Admin</x-slot>

    <div class="space-y-6">
        {{-- Hero --}}
        <section class="card relative overflow-hidden p-6 sm:p-8">
            <div class="surface-grid pointer-events-none absolute inset-0 opacity-70"></div>

            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-xl">
                    <p class="eyebrow">Ringkasan operasional</p>
                    <h2 class="mt-2 font-display text-2xl font-semibold tracking-tight text-neutral-900 sm:text-3xl">
                        Selamat datang, {{ auth()->user()->name }}
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                        Pantau kehadiran peserta magang, kelola pengguna, dan ekspor laporan dari satu tempat.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('admin.laporan.index') }}" class="btn-primary">
                            Lihat laporan
                            <x-nav-icon name="report" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                            Kelola pengguna
                        </a>
                    </div>
                </div>

                <div class="flex items-stretch gap-3">
                    <div class="rounded-2xl border border-neutral-200 bg-white/80 px-5 py-4 backdrop-blur">
                        <p class="eyebrow">Hari ini</p>
                        <p class="mt-1 font-display text-3xl font-semibold leading-none text-neutral-900">{{ now()->format('d') }}</p>
                        <p class="mt-1 text-xs text-neutral-500">{{ now()->translatedFormat('F Y') }}</p>
                    </div>
                    <div class="flex flex-col justify-between rounded-2xl border border-neutral-900 bg-neutral-900 px-5 py-4 text-white">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Menunggu</p>
                        <p class="font-display text-3xl font-semibold leading-none">{{ $stats['pending_izin'] }}</p>
                        <p class="text-[11px] text-neutral-400">pengajuan izin</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card icon="users" label="Peserta Aktif" :value="$stats['total_peserta']" hint="Orang" />
            <x-stat-card icon="profile" label="Pembimbing" :value="$stats['total_pembimbing']" hint="Orang" />
            <x-stat-card icon="check" label="Hadir Hari Ini" :value="$stats['hadir']">
                {{ $stats['terlambat'] }} terlambat
            </x-stat-card>
            <x-stat-card icon="alert" label="Izin & Alpha" :value="$stats['izin_sakit'] + $stats['alpha']">
                {{ $stats['izin_sakit'] }} izin &middot; {{ $stats['alpha'] }} alpha
            </x-stat-card>
        </div>

        {{-- Distribution + quick actions --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
            <x-attendance-bar
                class="lg:col-span-2"
                title="Distribusi Kehadiran Hari Ini"
                :description="'Rekap status absensi seluruh peserta pada '.now()->translatedFormat('l, d F Y').'.'"
                :items="[
                    ['label' => 'Hadir', 'value' => $stats['hadir'], 'class' => 'bg-neutral-900'],
                    ['label' => 'Terlambat', 'value' => $stats['terlambat'], 'class' => 'bg-neutral-600'],
                    ['label' => 'Izin / Sakit', 'value' => $stats['izin_sakit'], 'class' => 'bg-neutral-400'],
                    ['label' => 'Alpha', 'value' => $stats['alpha'], 'class' => 'bg-neutral-200'],
                ]"
            />

            <div class="card p-6">
                <h2 class="font-display text-base font-semibold text-neutral-900">Aksi Cepat</h2>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('admin.peserta.index') }}" class="quick-link">
                        <x-nav-icon name="intern" class="h-4 w-4 text-neutral-400" />
                        <span class="flex-1">Data peserta</span>
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-neutral-300" />
                    </a>
                    <a href="{{ route('admin.hari-libur.index') }}" class="quick-link">
                        <x-nav-icon name="holiday" class="h-4 w-4 text-neutral-400" />
                        <span class="flex-1">Hari libur</span>
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-neutral-300" />
                    </a>
                    <a href="{{ route('admin.pengaturan.index') }}" class="quick-link">
                        <x-nav-icon name="settings" class="h-4 w-4 text-neutral-400" />
                        <span class="flex-1">Pengaturan jam</span>
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-neutral-300" />
                    </a>
                    <a href="{{ route('admin.log.index') }}" class="quick-link">
                        <x-nav-icon name="log" class="h-4 w-4 text-neutral-400" />
                        <span class="flex-1">Log aktivitas</span>
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-neutral-300" />
                    </a>
                </div>
            </div>
        </div>

        {{-- Recent activity --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="card overflow-hidden">
                <div class="card-header">
                    <div>
                        <h2 class="font-display text-base font-semibold text-neutral-900">Absensi Terbaru Hari Ini</h2>
                        <p class="mt-0.5 text-xs text-neutral-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <a href="{{ route('admin.laporan.index') }}" class="link-arrow group">
                        Semua
                        <x-nav-icon name="chevron-down" class="h-3.5 w-3.5 -rotate-90" />
                    </a>
                </div>

                <div class="divide-y divide-neutral-100">
                    @forelse ($recentAttendances as $att)
                        <div class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-neutral-50/70">
                            <x-avatar :name="$att->user->name" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-neutral-900">{{ $att->user->name }}</p>
                                <p class="truncate text-xs text-neutral-500">{{ $att->user->intern?->institution ?? 'Peserta magang' }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="hidden font-display text-sm font-semibold text-neutral-900 sm:inline">{{ $att->check_in ?? '--:--' }}</span>
                                <x-status-badge :status="$att->status" />
                            </div>
                        </div>
                    @empty
                        <x-empty-state icon="calendar" title="Belum ada absensi hari ini" description="Data akan muncul setelah peserta melakukan absen masuk." />
                    @endforelse
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header">
                    <div>
                        <h2 class="font-display text-base font-semibold text-neutral-900">Log Aktivitas Terbaru</h2>
                        <p class="mt-0.5 text-xs text-neutral-500">Jejak perubahan terakhir di sistem</p>
                    </div>
                    <a href="{{ route('admin.log.index') }}" class="link-arrow group">
                        Semua
                        <x-nav-icon name="chevron-down" class="h-3.5 w-3.5 -rotate-90" />
                    </a>
                </div>

                <div class="p-5">
                    @if ($recentLogs->isNotEmpty())
                        <ol class="timeline-line">
                            @foreach ($recentLogs as $log)
                                <li class="relative">
                                    <span class="timeline-dot"></span>
                                    <div class="flex items-start justify-between gap-3">
                                        <p class="text-sm font-medium text-neutral-900">{{ $log->user?->name ?? 'Sistem' }}</p>
                                        <span class="shrink-0 text-[11px] text-neutral-400">{{ $log->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-0.5 text-xs leading-relaxed text-neutral-500">{{ $log->description }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <x-empty-state icon="log" title="Belum ada log aktivitas" description="Aktivitas pengguna akan tercatat di sini." />
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
