<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Absensi Magang — KPU Kota Ternate' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|poppins:500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-neutral-800 antialiased">
<a href="#main-content" class="skip-link">Lewati ke konten utama</a>
@php
    $currentUser = auth()->user();
    $initials = collect(explode(' ', $currentUser->name))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $roleLabel = match ($currentUser->role) {
        'admin' => 'Administrator',
        'pembimbing' => 'Pembimbing',
        default => 'Peserta Magang',
    };
@endphp

<div x-data="{ mobileMenuOpen: false }" class="min-h-screen bg-white">
    {{-- Desktop sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col border-r border-neutral-200 bg-white md:flex">
        <div class="flex h-16 items-center gap-3 border-b border-neutral-200 px-5">
            <img src="{{ asset('images/logo-kpu.jpg') }}" alt="Logo KPU Kota Ternate" class="h-9 w-9 rounded-lg object-contain">
            <div class="leading-tight">
                <div class="text-sm font-semibold text-neutral-900">KPU Kota Ternate</div>
                <div class="text-xs text-neutral-500">Absensi Magang</div>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi utama">
            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Menu Utama</p>
            @include('layouts.partials.nav-links')
        </nav>

        <div class="border-t border-neutral-200 p-4">
            <a href="{{ route('profile.edit') }}" class="mb-3 flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 transition hover:border-neutral-300 hover:bg-neutral-50">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-neutral-900 text-xs font-semibold text-white">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <p class="line-clamp-2 text-sm font-semibold leading-snug text-neutral-900">{{ $currentUser->name }}</p>
                    <p class="text-xs text-neutral-500">{{ $roleLabel }}</p>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary w-full justify-start gap-2.5">
                    <x-nav-icon name="logout" class="h-4 w-4" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile drawer --}}
    <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-40 md:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <div @click="mobileMenuOpen = false" class="absolute inset-0 bg-neutral-900/25 backdrop-blur-[2px]"></div>
        <aside class="relative z-50 flex h-full w-72 max-w-[85%] flex-col border-r border-neutral-200 bg-white">
            <div class="flex h-16 items-center justify-between border-b border-neutral-200 px-5">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-kpu.jpg') }}" alt="Logo KPU" class="h-8 w-8 rounded-lg object-contain">
                    <span class="text-sm font-semibold text-neutral-900">KPU Kota Ternate</span>
                </div>
                <button @click="mobileMenuOpen = false" class="rounded-lg p-2 text-neutral-500 transition hover:bg-neutral-100 hover:text-neutral-900" aria-label="Tutup menu">
                    <x-nav-icon name="close" class="h-5 w-5" />
                </button>
            </div>
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi seluler">
                <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Menu Utama</p>
                @include('layouts.partials.nav-links')
            </nav>
            <div class="border-t border-neutral-200 p-4">
                <div class="mb-3 flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-neutral-900 text-xs font-semibold text-white">{{ $initials }}</div>
                    <div class="min-w-0">
                        <p class="line-clamp-2 text-sm font-semibold leading-snug text-neutral-900">{{ $currentUser->name }}</p>
                        <p class="text-xs text-neutral-500">{{ $roleLabel }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary w-full justify-start gap-2.5">
                        <x-nav-icon name="logout" class="h-4 w-4" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>

    {{-- Main content --}}
    <div class="flex min-h-screen flex-col md:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-neutral-200 bg-white/90 px-4 backdrop-blur sm:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <button @click="mobileMenuOpen = true" class="rounded-lg border border-neutral-200 p-2 text-neutral-600 transition hover:bg-neutral-50 hover:text-neutral-900 md:hidden" aria-label="Buka menu">
                    <x-nav-icon name="menu" class="h-5 w-5" />
                </button>
                <h1 class="truncate font-display text-base font-semibold text-neutral-900 sm:text-lg">
                    {{ $header ?? 'Dashboard' }}
                </h1>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <span class="hidden text-xs text-neutral-500 sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-full border border-neutral-200 py-1 pl-1 pr-3 transition hover:border-neutral-300 hover:bg-neutral-50">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-neutral-900 text-[11px] font-semibold text-white">{{ $initials }}</span>
                    <span class="hidden text-xs font-medium text-neutral-700 sm:inline">Profil</span>
                </a>
            </div>
        </header>

        <main id="main-content" class="animate-fade-up mx-auto w-full max-w-7xl flex-1 px-4 py-6 pb-24 sm:px-6 sm:py-8 md:pb-10 lg:px-8">
            @if (session('success'))
                <div class="alert-success mb-5">
                    <x-nav-icon name="check" class="mt-0.5 h-4 w-4 shrink-0" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error mb-5">
                    <x-nav-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error mb-5">
                    <x-nav-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0" />
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>

        @if ($currentUser->isPeserta())
            @php
                $mobileLinks = [
                    ['route' => 'peserta.dashboard', 'label' => 'Beranda', 'icon' => 'dashboard'],
                    ['route' => 'peserta.absensi', 'label' => 'Absen', 'icon' => 'calendar'],
                    ['route' => 'peserta.riwayat', 'label' => 'Riwayat', 'icon' => 'history'],
                    ['route' => 'peserta.izin', 'label' => 'Izin', 'icon' => 'leave'],
                    ['route' => 'peserta.logbook', 'label' => 'Logbook', 'icon' => 'book'],
                ];
            @endphp
            <nav class="fixed inset-x-0 bottom-0 z-30 flex justify-around border-t border-neutral-200 bg-white/95 py-2 backdrop-blur md:hidden" aria-label="Navigasi cepat">
                @foreach ($mobileLinks as $link)
                    @php $active = request()->routeIs($link['route']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="flex min-w-14 flex-col items-center gap-1 rounded-xl px-2 py-1 text-[11px] font-medium transition {{ $active ? 'bg-neutral-900 text-white' : 'text-neutral-400 hover:bg-neutral-100 hover:text-neutral-700' }}"
                       aria-current="{{ $active ? 'page' : 'false' }}">
                        <x-nav-icon :name="$link['icon']" class="h-5 w-5" />
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        @endif
    </div>
</div>
</body>
</html>
