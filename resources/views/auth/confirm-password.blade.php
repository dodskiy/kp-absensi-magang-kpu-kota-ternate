<x-guest-layout>
    <div class="mb-7">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Keamanan akun</p>
        <h1 class="mt-2 font-display text-2xl font-semibold tracking-tight text-neutral-900">Konfirmasi password</h1>
        <p class="mt-1 text-sm leading-relaxed text-neutral-500">
            Area ini dilindungi. Masukkan password Anda untuk melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end pt-1">
            <x-primary-button>Konfirmasi</x-primary-button>
        </div>
    </form>
</x-guest-layout>
