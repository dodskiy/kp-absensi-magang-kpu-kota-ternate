<x-guest-layout :title="'Masuk'">
    <div class="mb-7">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Selamat datang kembali</p>
        <h1 class="mt-2 font-display text-2xl font-semibold tracking-tight text-neutral-900">Masuk ke akun Anda</h1>
        <p class="mt-1 text-sm text-neutral-500">Gunakan email, username, atau NIM yang terdaftar.</p>
    </div>

    @if (session('status'))
        <div class="alert-success mb-5" role="status">
            <x-nav-icon name="check" class="mt-0.5 h-4 w-4 shrink-0" />
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error mb-5" role="alert">
            <x-nav-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0" />
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
        @csrf

        <div>
            <label for="email" class="label">Email / Username / NIM</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-neutral-400">
                    <x-nav-icon name="mail" class="h-4 w-4" />
                </span>
                <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    autocapitalize="none" spellcheck="false"
                    placeholder="nama@kpu-ternate.go.id atau 202301001"
                    class="w-full py-2.5 pl-10 pr-3.5">
            </div>
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between gap-3">
                <label for="password" class="block text-xs font-medium text-neutral-600">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-neutral-500 transition hover:text-neutral-900 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2">Lupa password?</a>
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-neutral-400">
                    <x-nav-icon name="lock" class="h-4 w-4" />
                </span>
                <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                    class="w-full py-2.5 pl-10 pr-12">
                <button type="button" @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-neutral-400 transition hover:text-neutral-700 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2"
                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                    :aria-pressed="showPassword">
                    <svg x-show="!showPassword" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 002.83 2.83M9.88 5.09A10.94 10.94 0 0112 5c6.5 0 10 7 10 7a17.4 17.4 0 01-3.06 3.94M6.06 6.06A17.4 17.4 0 002 12s3.5 7 10 7a10.9 10.9 0 004.24-.85" />
                    </svg>
                </button>
            </div>
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-neutral-600">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-neutral-300 text-neutral-900 focus:ring-neutral-900">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="btn-primary w-full py-2.5">Masuk</button>
    </form>

    <p class="mt-6 text-center text-xs leading-relaxed text-neutral-400">
        Belum memiliki akun? Akun peserta dan pembimbing dibuat oleh Admin KPU Kota Ternate.
    </p>

    <p class="mt-4 flex items-center justify-center gap-1.5 border-t border-neutral-100 pt-4 text-[11px] text-neutral-400">
        <x-nav-icon name="lock" class="h-3.5 w-3.5" />
        Koneksi aman &middot; data absensi terlindungi
    </p>
</x-guest-layout>
