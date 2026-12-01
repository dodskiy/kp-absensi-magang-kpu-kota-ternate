<x-app-layout>
    <x-slot name="header">Pengaturan Jam Kerja & Lokasi Kantor</x-slot>

    @php
        $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $activeDays = $setting->working_days ?? [1,2,3,4,5];
    @endphp

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="card p-6 space-y-6">
            @csrf @method('PUT')

            <div>
                <h3 class="text-sm font-semibold text-neutral-900 mb-3">Jam Kerja</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Jam Masuk</label>
                        <input type="time" name="work_start" value="{{ substr($setting->work_start, 0, 5) }}" required class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Batas Terlambat</label>
                        <input type="time" name="late_limit" value="{{ substr($setting->late_limit, 0, 5) }}" required class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Jam Pulang</label>
                        <input type="time" name="work_end" value="{{ substr($setting->work_end, 0, 5) }}" required class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-neutral-900 mb-3">Hari Kerja</h3>
                <div class="flex flex-wrap gap-3">
                    @foreach ($dayNames as $num => $name)
                        <label class="inline-flex items-center gap-2 text-sm text-neutral-700">
                            <input type="checkbox" name="working_days[]" value="{{ $num }}" @checked(in_array($num, $activeDays))
                                class="rounded border-neutral-300 text-neutral-900 focus:ring-neutral-900">
                            {{ $name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-neutral-900 mb-3">Lokasi Kantor KPU & Validasi GPS</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Latitude</label>
                        <input type="number" step="0.0000001" name="office_lat" value="{{ $setting->office_lat }}" required class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Longitude</label>
                        <input type="number" step="0.0000001" name="office_lng" value="{{ $setting->office_lng }}" required class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-neutral-600 mb-1">Radius (meter)</label>
                        <input type="number" name="radius_meter" value="{{ $setting->radius_meter }}" min="10" max="10000" required class="w-full rounded-lg border-neutral-300 text-sm">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="inline-flex items-center gap-2 text-sm text-neutral-700">
                        <input type="hidden" name="require_location" value="0">
                        <input type="checkbox" name="require_location" value="1" @checked($setting->require_location)
                            class="rounded border-neutral-300 text-neutral-900 focus:ring-neutral-900">
                        Wajibkan validasi lokasi (geolokasi) saat absen masuk
                    </label>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</x-app-layout>
