<x-app-layout>
    <x-slot name="header">Absensi Harian</x-slot>

    <div class="max-w-xl mx-auto">
        <div class="card p-6 sm:p-8 text-center">
            <p class="text-sm font-medium text-neutral-500">{{ now()->translatedFormat('l, d F Y') }}</p>
            <div id="digital-clock" class="mt-2 text-4xl sm:text-5xl font-bold tracking-tight text-neutral-900 tabular-nums">
                {{ now()->format('H:i:s') }}
            </div>
            <p class="mt-1 text-xs text-neutral-400">Waktu Server (WIT &middot; Asia/Jayapura)</p>

            <div class="mt-6 pt-6 border-t border-neutral-100">
                @if (! $isWorkingDay && ! $todayAttendance)
                    <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-4 text-sm text-neutral-600">
                        Hari ini merupakan hari libur / akhir pekan. Absensi tidak diperlukan.
                    </div>
                @elseif (! $todayAttendance)
                    <form id="checkin-form" method="POST" action="{{ route('peserta.absensi.masuk') }}" enctype="multipart/form-data" class="space-y-4 text-left">
                        @csrf
                        <input type="hidden" name="latitude" id="lat-input">
                        <input type="hidden" name="longitude" id="lng-input">

                        @if ($settings->require_location)
                            <div id="geo-status" class="rounded-lg border border-neutral-200 bg-neutral-50 px-3 py-2 text-xs text-neutral-600 text-center">
                                Mengambil koordinat lokasi kantor (radius maks {{ $settings->radius_meter }} m)...
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-medium text-neutral-600 mb-1">Foto Selfie (Opsional)</label>
                            <div x-data="{ fileName: '' }" class="flex flex-wrap items-center gap-3">
                                <label class="btn-secondary cursor-pointer">
                                    <x-nav-icon name="camera" class="h-4 w-4" />
                                    <span>Ambil / pilih foto</span>
                                    <input type="file" name="photo" accept="image/*" capture="user" class="sr-only"
                                        @change="fileName = $event.target.files.length ? $event.target.files[0].name : ''">
                                </label>
                                <span class="truncate text-xs text-neutral-500" x-text="fileName || 'Belum ada file dipilih'">Belum ada file dipilih</span>
                            </div>
                        </div>

                        <button type="submit" id="checkin-btn"
                            class="btn-primary w-full py-3.5 text-base rounded-xl">
                            Absen Masuk
                        </button>
                    </form>
                @elseif ($todayAttendance->check_in && ! $todayAttendance->check_out)
                    <div class="mb-5 space-y-2">
                        <div class="text-sm text-neutral-600">
                            Anda sudah Absen Masuk pukul <span class="font-semibold text-neutral-900">{{ $todayAttendance->check_in }} WIT</span>
                        </div>
                        <div><x-status-badge :status="$todayAttendance->status" /></div>
                    </div>

                    <form method="POST" action="{{ route('peserta.absensi.pulang') }}">
                        @csrf
                        <button type="submit"
                            class="btn-primary w-full py-3.5 text-base rounded-xl">
                            Absen Pulang
                        </button>
                    </form>
                @else
                    <div class="space-y-2">
                        <div class="flex justify-center"><x-status-badge :status="$todayAttendance->status" /></div>
                        <p class="text-sm text-neutral-700">Absensi hari ini telah selesai.</p>
                        <div class="text-xs text-neutral-500">
                            Masuk: {{ $todayAttendance->check_in ?? '-' }} WIT &middot; Pulang: {{ $todayAttendance->check_out ?? '-' }} WIT
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        (function () {
            const clockEl = document.getElementById('digital-clock');
            let serverMs = {{ now()->timestamp * 1000 }};
            setInterval(() => {
                serverMs += 1000;
                const d = new Date(serverMs);
                const fmt = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Jayapura',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).format(d);
                if (clockEl) clockEl.textContent = fmt;
            }, 1000);

            const latInput = document.getElementById('lat-input');
            const lngInput = document.getElementById('lng-input');
            const geoStatus = document.getElementById('geo-status');
            if (latInput && navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        latInput.value = pos.coords.latitude.toFixed(7);
                        lngInput.value = pos.coords.longitude.toFixed(7);
                        if (geoStatus) geoStatus.textContent = 'Lokasi terdeteksi: ' + latInput.value + ', ' + lngInput.value;
                    },
                    () => {
                        if (geoStatus) geoStatus.textContent = 'Gagal mengakses GPS. Izinkan akses lokasi pada browser Anda.';
                    },
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            }
        })();
    </script>
</x-app-layout>
