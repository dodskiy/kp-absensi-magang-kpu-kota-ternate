<x-app-layout>
    <x-slot name="header">Dashboard Pembimbing</x-slot>

    <div class="space-y-6">
        {{-- Hero --}}
        <section class="card relative overflow-hidden p-6 sm:p-8">
            <div class="surface-grid pointer-events-none absolute inset-0 opacity-70"></div>

            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-xl">
                    <p class="eyebrow">Pembimbing magang</p>
                    <h2 class="mt-2 font-display text-2xl font-semibold tracking-tight text-neutral-900 sm:text-3xl">
                        Selamat datang, {{ auth()->user()->name }}
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                        Pantau kehadiran peserta bimbingan, tinjau pengajuan izin, dan beri catatan logbook.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('pembimbing.peserta') }}" class="btn-primary">
                            Lihat peserta
                            <x-nav-icon name="users" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('pembimbing.rekap') }}" class="btn-secondary">Rekap kehadiran</a>
                    </div>
                </div>

                <div class="flex items-stretch gap-3">
                    <div class="rounded-2xl border border-neutral-200 bg-white/80 px-5 py-4 text-center backdrop-blur">
                        <p class="eyebrow">Bimbingan</p>
                        <p class="mt-1 font-display text-3xl font-semibold leading-none text-neutral-900">{{ $stats['total_peserta'] }}</p>
                        <p class="mt-1 text-[11px] text-neutral-500">peserta</p>
                    </div>
                    <div class="flex flex-col justify-between rounded-2xl border border-neutral-900 bg-neutral-900 px-5 py-4 text-white">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Menunggu</p>
                        <p class="font-display text-3xl font-semibold leading-none">{{ $pendingLeaves->count() }}</p>
                        <p class="text-[11px] text-neutral-400">pengajuan izin</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card icon="check" label="Hadir Hari Ini" :value="$stats['hadir']" hint="Hari ini">
                Dari {{ $stats['total_peserta'] }} peserta bimbingan
            </x-stat-card>
            <x-stat-card icon="clock" label="Terlambat" :value="$stats['terlambat']" hint="Hari ini">
                Perlu ditinjau
            </x-stat-card>
            <x-stat-card icon="leave" label="Izin / Sakit" :value="$stats['izin_sakit']" hint="Hari ini">
                Pengajuan disetujui
            </x-stat-card>
            <x-stat-card icon="alert" label="Alpha" :value="$stats['alpha']" hint="Hari ini">
                Tanpa keterangan
            </x-stat-card>
        </div>

        {{-- Distribution + pending leaves --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
            <x-attendance-bar
                class="lg:col-span-2"
                title="Distribusi Kehadiran Peserta Bimbingan"
                :description="'Rekap status absensi pada '.now()->translatedFormat('l, d F Y').'.'"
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
                    <a href="{{ route('pembimbing.izin') }}" class="quick-link">
                        <x-nav-icon name="leave" class="h-4 w-4 text-neutral-400" />
                        <span class="flex-1">Persetujuan izin</span>
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-neutral-300" />
                    </a>
                    <a href="{{ route('pembimbing.logbook') }}" class="quick-link">
                        <x-nav-icon name="book" class="h-4 w-4 text-neutral-400" />
                        <span class="flex-1">Logbook peserta</span>
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-neutral-300" />
                    </a>
                    <a href="{{ route('pembimbing.rekap') }}" class="quick-link">
                        <x-nav-icon name="report" class="h-4 w-4 text-neutral-400" />
                        <span class="flex-1">Rekap kehadiran</span>
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90 text-neutral-300" />
                    </a>
                </div>
            </div>
        </div>

        {{-- Lists --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="card overflow-hidden">
                <div class="card-header">
                    <div>
                        <h2 class="font-display text-base font-semibold text-neutral-900">Status Peserta Hari Ini</h2>
                        <p class="mt-0.5 text-xs text-neutral-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <a href="{{ route('pembimbing.peserta') }}" class="link-arrow">
                        Semua
                        <x-nav-icon name="chevron-down" class="h-3.5 w-3.5 -rotate-90" />
                    </a>
                </div>

                <div class="divide-y divide-neutral-100">
                    @forelse ($interns as $intern)
                        @php $att = $intern->user->attendances->first(); @endphp
                        <div class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-neutral-50/70">
                            <x-avatar :name="$intern->user->name" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-neutral-900">{{ $intern->user->name }}</p>
                                <p class="truncate text-xs text-neutral-500">{{ $intern->institution }}</p>
                            </div>
                            @if ($att)
                                <x-status-badge :status="$att->status" />
                            @else
                                <x-status-badge status="Belum Absen" />
                            @endif
                        </div>
                    @empty
                        <x-empty-state icon="users" title="Belum ada peserta bimbingan" description="Peserta akan muncul setelah ditugaskan oleh admin." />
                    @endforelse
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header">
                    <div>
                        <h2 class="font-display text-base font-semibold text-neutral-900">Pengajuan Izin Menunggu</h2>
                        <p class="mt-0.5 text-xs text-neutral-500">Perlu persetujuan Anda</p>
                    </div>
                    <a href="{{ route('pembimbing.izin') }}" class="link-arrow">
                        Kelola
                        <x-nav-icon name="chevron-down" class="h-3.5 w-3.5 -rotate-90" />
                    </a>
                </div>

                <div class="divide-y divide-neutral-100">
                    @forelse ($pendingLeaves as $leave)
                        <div class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-neutral-50/70">
                            <x-avatar :name="$leave->user->name" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-neutral-900">{{ $leave->user->name }}</p>
                                <p class="truncate text-xs text-neutral-500">
                                    {{ ucfirst($leave->type) }} &middot; {{ $leave->start_date->format('d/m/Y') }} – {{ $leave->end_date->format('d/m/Y') }}
                                </p>
                            </div>
                            <x-status-badge :status="$leave->status" />
                        </div>
                    @empty
                        <x-empty-state icon="check" title="Tidak ada pengajuan menunggu" description="Semua pengajuan izin sudah ditinjau." />
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
