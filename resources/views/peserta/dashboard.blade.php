<x-app-layout>
    <x-slot name="header">Dashboard Peserta</x-slot>

    @php
        $intern = $user->intern;
        $progress = 0;
        $dayNumber = null;
        $totalDays = null;
        $periodLabel = null;

        if ($intern) {
            $start = $intern->start_date->copy()->startOfDay();
            $end = $intern->end_date->copy()->startOfDay();
            $totalDays = max(1, (int) $start->diffInDays($end) + 1);
            $dayNumber = max(0, min($totalDays, (int) $start->diffInDays(now()->startOfDay()) + 1));
            $progress = (int) round(($dayNumber / $totalDays) * 100);
            $periodLabel = $start->translatedFormat('d M Y').' – '.$end->translatedFormat('d M Y');
        }
    @endphp

    <div class="space-y-6">
        {{-- Hero --}}
        <section class="card relative overflow-hidden p-6 sm:p-8">
            <div class="surface-grid pointer-events-none absolute inset-0 opacity-70"></div>

            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <p class="eyebrow">Dashboard peserta</p>
                    <h2 class="mt-2 font-display text-2xl font-semibold tracking-tight text-neutral-900 sm:text-3xl">
                        Halo, {{ $user->name }}
                    </h2>

                    @if ($intern)
                        <p class="mt-2 text-sm text-neutral-500">
                            {{ $intern->nim_nis }} &middot; {{ $intern->institution }} &middot; {{ $intern->major }}
                        </p>
                    @endif

                    @if ($intern && $totalDays)
                        <div class="mt-6 max-w-md">
                            <div class="flex items-center justify-between text-xs text-neutral-500">
                                <span>Hari ke-{{ $dayNumber }} dari {{ $totalDays }}</span>
                                <span class="font-semibold text-neutral-900">{{ $progress }}%</span>
                            </div>
                            <div class="progress-track mt-2">
                                <div class="progress-fill" style="width: {{ $progress }}%"></div>
                            </div>
                            <p class="mt-2 text-[11px] text-neutral-400">Periode magang: {{ $periodLabel }}</p>
                        </div>
                    @endif
                </div>

                <div class="w-full rounded-2xl border border-neutral-200 bg-white/80 p-5 backdrop-blur sm:max-w-xs">
                    <div class="flex items-center justify-between">
                        <p class="eyebrow">Status hari ini</p>
                        @if ($todayAttendance)
                            <x-status-badge :status="$todayAttendance->status" />
                        @else
                            <span class="rounded-full border border-neutral-200 bg-neutral-50 px-2.5 py-0.5 text-xs font-medium text-neutral-500">Belum absen</span>
                        @endif
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-[11px] text-neutral-400">Masuk</p>
                            <p class="font-display text-lg font-semibold text-neutral-900">{{ $todayAttendance?->check_in ?? '--:--' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-neutral-400">Pulang</p>
                            <p class="font-display text-lg font-semibold text-neutral-900">{{ $todayAttendance?->check_out ?? '--:--' }}</p>
                        </div>
                    </div>

                    <a href="{{ route('peserta.absensi') }}" class="btn-primary mt-4 w-full">
                        Buka halaman absen
                        <x-nav-icon name="chevron-down" class="h-4 w-4 -rotate-90" />
                    </a>
                </div>
            </div>
        </section>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-stat-card icon="clock" label="Jam Masuk Hari Ini" :value="$todayAttendance?->check_in ?? '--:--'" hint="WIT">
                Batas terlambat {{ substr($settings->late_limit, 0, 5) }}
            </x-stat-card>
            <x-stat-card icon="logout" label="Jam Pulang Hari Ini" :value="$todayAttendance?->check_out ?? '--:--'" hint="WIT">
                Jam pulang {{ substr($settings->work_end, 0, 5) }}
            </x-stat-card>
            <x-stat-card icon="check" label="Hadir Bulan Ini" :value="$summary['hadir']" :hint="now()->translatedFormat('M Y')">
                {{ $summary['terlambat'] }} kali terlambat
            </x-stat-card>
            <x-stat-card icon="leave" label="Izin & Alpha" :value="$summary['izin'] + $summary['alpha']" :hint="now()->translatedFormat('M Y')">
                {{ $summary['izin'] }} izin &middot; {{ $summary['alpha'] }} alpha
            </x-stat-card>
        </div>

        {{-- Distribution + quick links --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
            <x-attendance-bar
                class="lg:col-span-2"
                title="Ringkasan Kehadiran Bulan Ini"
                :description="'Rekap status absensi Anda pada '.now()->translatedFormat('F Y').'.'"
                :items="[
                    ['label' => 'Hadir', 'value' => $summary['hadir'], 'class' => 'bg-neutral-900'],
                    ['label' => 'Terlambat', 'value' => $summary['terlambat'], 'class' => 'bg-neutral-600'],
                    ['label' => 'Izin / Sakit', 'value' => $summary['izin'], 'class' => 'bg-neutral-400'],
                    ['label' => 'Alpha', 'value' => $summary['alpha'], 'class' => 'bg-neutral-200'],
                ]"
            />

            <div class="card p-6">
                <h2 class="font-display text-base font-semibold text-neutral-900">Akses Cepat</h2>
                <p class="mt-1 text-xs text-neutral-500">Menu yang paling sering Anda gunakan.</p>

                <div class="mt-4 grid grid-cols-2 gap-2">
                    <a href="{{ route('peserta.absensi') }}" class="quick-link flex-col items-start gap-2 px-3 py-3">
                        <x-nav-icon name="calendar" class="h-5 w-5 text-neutral-400" />
                        <span>Absensi</span>
                    </a>
                    <a href="{{ route('peserta.riwayat') }}" class="quick-link flex-col items-start gap-2 px-3 py-3">
                        <x-nav-icon name="history" class="h-5 w-5 text-neutral-400" />
                        <span>Riwayat</span>
                    </a>
                    <a href="{{ route('peserta.izin') }}" class="quick-link flex-col items-start gap-2 px-3 py-3">
                        <x-nav-icon name="leave" class="h-5 w-5 text-neutral-400" />
                        <span>Izin</span>
                    </a>
                    <a href="{{ route('peserta.logbook') }}" class="quick-link flex-col items-start gap-2 px-3 py-3">
                        <x-nav-icon name="book" class="h-5 w-5 text-neutral-400" />
                        <span>Logbook</span>
                    </a>
                </div>

                @if ($pendingLeaves > 0)
                    <div class="mt-4 flex items-start gap-2 rounded-xl border border-neutral-200 bg-neutral-50 px-3 py-2.5 text-xs text-neutral-600">
                        <x-nav-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0 text-neutral-500" />
                        <span>{{ $pendingLeaves }} pengajuan izin sedang menunggu persetujuan.</span>
                    </div>
                @endif
            </div>
        </div>
        {{-- Recent attendance --}}
        <div class="card overflow-hidden">
            <div class="card-header">
                <div>
                    <h2 class="font-display text-base font-semibold text-neutral-900">Absensi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-neutral-500">Lima catatan absensi terakhir Anda</p>
                </div>
                <a href="{{ route('peserta.riwayat') }}" class="link-arrow">
                    Lihat riwayat
                    <x-nav-icon name="chevron-down" class="h-3.5 w-3.5 -rotate-90" />
                </a>
            </div>

            <div class="divide-y divide-neutral-100">
                @forelse ($recentAttendances as $att)
                    <div class="flex items-center gap-4 px-5 py-3.5 transition hover:bg-neutral-50/70">
                        <div class="flex h-11 w-11 shrink-0 flex-col items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50">
                            <span class="font-display text-sm font-semibold leading-none text-neutral-900">{{ $att->date->format('d') }}</span>
                            <span class="mt-0.5 text-[9px] uppercase tracking-wide text-neutral-400">{{ $att->date->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-neutral-900">{{ $att->date->translatedFormat('l') }}</p>
                            <p class="text-xs text-neutral-500">
                                Masuk {{ $att->check_in ?? '--:--' }} &middot; Pulang {{ $att->check_out ?? '--:--' }}
                            </p>
                        </div>
                        <x-status-badge :status="$att->status" />
                    </div>
                @empty
                    <x-empty-state icon="history" title="Belum ada riwayat absensi" description="Catatan absensi akan muncul setelah Anda melakukan absen." />
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
