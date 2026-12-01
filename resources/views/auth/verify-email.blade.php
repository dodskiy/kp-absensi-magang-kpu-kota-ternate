<x-guest-layout>
    <div class="mb-7">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Verifikasi akun</p>
        <h1 class="mt-2 font-display text-2xl font-semibold tracking-tight text-neutral-900">Verifikasi email</h1>
        <p class="mt-1 text-sm leading-relaxed text-neutral-500">
            Sebelum melanjutkan, verifikasi alamat email Anda melalui tautan yang telah kami kirim.
            Jika tidak menerima email, kami dapat mengirim ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm text-neutral-700">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Kirim ulang email</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-neutral-500 transition hover:text-neutral-900">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
