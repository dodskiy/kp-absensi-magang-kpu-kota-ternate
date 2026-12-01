<x-guest-layout>
    <div class="mb-7">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Pemulihan akun</p>
        <h1 class="mt-2 font-display text-2xl font-semibold tracking-tight text-neutral-900">Lupa password?</h1>
        <p class="mt-1 text-sm leading-relaxed text-neutral-500">
            Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@kpu-ternate.go.id" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <a href="{{ route('login') }}" class="text-sm font-medium text-neutral-500 transition hover:text-neutral-900">Kembali ke login</a>
            <x-primary-button>Kirim tautan reset</x-primary-button>
        </div>
    </form>
</x-guest-layout>
