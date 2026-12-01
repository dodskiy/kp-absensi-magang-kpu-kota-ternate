<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#ffffff">

        <title>{{ $title ?? 'Masuk' }} — Absensi Magang KPU Kota Ternate</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|poppins:500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-bg min-h-dvh text-neutral-800 antialiased">
        <div class="mx-auto flex min-h-dvh w-full max-w-6xl flex-col lg:flex-row">

            {{-- Brand / information panel --}}
            <aside class="relative hidden flex-1 flex-col justify-between overflow-hidden border-neutral-200 p-10 lg:flex lg:border-r xl:p-14">
                <div class="pointer-events-none absolute -right-24 top-1/3 h-96 w-96 rounded-full border border-neutral-200/80"></div>
                <div class="pointer-events-none absolute -right-10 top-1/3 h-64 w-64 rounded-full border border-neutral-200/60"></div>
                <div class="pointer-events-none absolute right-10 top-1/3 h-32 w-32 rounded-full border border-neutral-200/50"></div>

                <a href="{{ route('login') }}" class="relative flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-neutral-200 bg-white p-1.5 shadow-card">
                        <img src="{{ asset('images/logo-kpu.jpg') }}" alt="Logo KPU Kota Ternate" class="h-full w-full object-contain">
                    </span>
                    <span class="leading-tight">
                        <span class="block font-display text-sm font-semibold text-neutral-900">KPU Kota Ternate</span>
                        <span class="block text-xs text-neutral-500">Absensi Peserta Magang</span>
                    </span>
                </a>

                <div class="relative max-w-md">
                    <span class="inline-flex items-center gap-2 rounded-full border border-neutral-200 bg-white px-3 py-1 text-[11px] font-semibold text-neutral-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-neutral-900"></span>
                        Portal Internal
                    </span>
                    <p class="mt-6 text-[11px] font-semibold uppercase tracking-[0.22em] text-neutral-400">Sistem Absensi Digital</p>
                    <h1 class="mt-3 font-display text-4xl font-semibold leading-[1.12] tracking-tight text-neutral-900">
                        Kehadiran magang yang rapi, jelas, dan terpercaya.
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-neutral-500">
                        Catat absensi masuk dan pulang, ajukan izin, serta isi logbook kegiatan
                        dalam satu tempat yang sederhana.
                    </p>

                    <ul class="mt-8 space-y-4 text-sm text-neutral-600">
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-neutral-200 bg-white font-display text-[11px] font-semibold text-neutral-900">01</span>
                            Absensi harian dengan jam WIT real-time
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-neutral-200 bg-white font-display text-[11px] font-semibold text-neutral-900">02</span>
                            Pengajuan izin dan persetujuan pembimbing
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-neutral-200 bg-white font-display text-[11px] font-semibold text-neutral-900">03</span>
                            Rekap kehadiran dan ekspor laporan
                        </li>
                    </ul>
                </div>

                <div class="relative flex flex-wrap items-center gap-2 text-xs text-neutral-400">
                    <span class="rounded-full border border-neutral-200 bg-white px-3 py-1">Absensi</span>
                    <span class="rounded-full border border-neutral-200 bg-white px-3 py-1">Izin</span>
                    <span class="rounded-full border border-neutral-200 bg-white px-3 py-1">Logbook</span>
                    <span class="rounded-full border border-neutral-200 bg-white px-3 py-1">Laporan</span>
                </div>
            </aside>

            {{-- Form panel --}}
            <main class="flex flex-1 flex-col justify-center px-4 py-10 sm:px-8">
                <div class="mx-auto w-full max-w-md">
                    <a href="{{ route('login') }}" class="mb-6 flex items-center gap-3 lg:hidden">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-white p-1.5 shadow-card">
                            <img src="{{ asset('images/logo-kpu.jpg') }}" alt="Logo KPU Kota Ternate" class="h-full w-full object-contain">
                        </span>
                        <span class="leading-tight">
                            <span class="block font-display text-sm font-semibold text-neutral-900">KPU Kota Ternate</span>
                            <span class="block text-xs text-neutral-500">Absensi Peserta Magang</span>
                        </span>
                    </a>

                    <div class="card relative overflow-hidden p-6 sm:p-8">
                        <span class="absolute inset-x-0 top-0 h-1 bg-neutral-900"></span>
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-neutral-400">
                        &copy; {{ date('Y') }} KPU Kota Ternate &middot; Zona waktu Asia/Jayapura (WIT)
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
