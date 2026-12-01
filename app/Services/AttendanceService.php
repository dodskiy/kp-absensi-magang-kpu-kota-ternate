<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\OfficeSetting;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function isWorkingDay(Carbon $date, ?OfficeSetting $settings = null): bool
    {
        $settings ??= OfficeSetting::current();
        $workingDays = $settings->working_days ?? [1, 2, 3, 4, 5];

        if (! in_array($date->dayOfWeekIso, array_map('intval', $workingDays), true)) {
            return false;
        }

        return ! Holiday::whereDate('date', $date->toDateString())->exists();
    }

    public function calculateDistanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function checkIn(
        User $user,
        ?float $lat = null,
        ?float $lng = null,
        ?UploadedFile $photo = null
    ): Attendance {
        $now = now();
        $today = $now->toDateString();
        $settings = OfficeSetting::current();

        if (! $this->isWorkingDay($now, $settings)) {
            throw ValidationException::withMessages([
                'attendance' => 'Hari ini bukan hari kerja atau merupakan hari libur.',
            ]);
        }

        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'attendance' => 'Anda sudah tercatat absen/izin hari ini.',
            ]);
        }

        if ($settings->require_location) {
            if ($lat === null || $lng === null) {
                throw ValidationException::withMessages([
                    'attendance' => 'Lokasi GPS wajib diaktifkan untuk melakukan absen masuk.',
                ]);
            }

            $distance = $this->calculateDistanceMeters(
                (float) $settings->office_lat,
                (float) $settings->office_lng,
                $lat,
                $lng
            );

            if ($distance > $settings->radius_meter) {
                $rounded = (int) round($distance);
                throw ValidationException::withMessages([
                    'attendance' => "Lokasi Anda berada di luar radius kantor KPU Kota Ternate ({$rounded} m, maksimal {$settings->radius_meter} m).",
                ]);
            }
        }

        $photoPath = $photo ? $photo->store('attendance-photos', 'public') : null;
        $currentTime = $now->format('H:i:s');
        $status = $currentTime > $settings->late_limit ? 'terlambat' : 'hadir';

        return Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'check_in' => $currentTime,
            'status' => $status,
            'check_in_lat' => $lat,
            'check_in_lng' => $lng,
            'check_in_photo' => $photoPath,
        ]);
    }

    public function checkOut(User $user): Attendance
    {
        $now = now();
        $today = $now->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (! $attendance || ! $attendance->check_in) {
            throw ValidationException::withMessages([
                'attendance' => 'Anda belum melakukan absen masuk hari ini.',
            ]);
        }

        if ($attendance->check_out) {
            throw ValidationException::withMessages([
                'attendance' => 'Anda sudah melakukan absen pulang hari ini.',
            ]);
        }

        $attendance->update([
            'check_out' => $now->format('H:i:s'),
        ]);

        return $attendance->fresh();
    }

    public function syncApprovedLeave(LeaveRequest $leave): void
    {
        $settings = OfficeSetting::current();
        $period = CarbonPeriod::create($leave->start_date, $leave->end_date);

        foreach ($period as $date) {
            if (! $this->isWorkingDay($date, $settings)) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'user_id' => $leave->user_id,
                    'date' => $date->toDateString(),
                ],
                [
                    'status' => $leave->type,
                    'note' => ucfirst($leave->type).' disetujui: '.$leave->reason,
                ]
            );
        }
    }

    public function markAlphaForDate(Carbon $date): int
    {
        $settings = OfficeSetting::current();
        if (! $this->isWorkingDay($date, $settings)) {
            return 0;
        }

        $dateStr = $date->toDateString();

        $internUsers = User::where('role', 'peserta')
            ->where('is_active', true)
            ->whereHas('intern', function ($query) use ($dateStr) {
                $query->whereDate('start_date', '<=', $dateStr)
                    ->whereDate('end_date', '>=', $dateStr);
            })
            ->whereDoesntHave('attendances', function ($query) use ($dateStr) {
                $query->whereDate('date', $dateStr);
            })
            ->get();

        $count = 0;
        foreach ($internUsers as $user) {
            Attendance::create([
                'user_id' => $user->id,
                'date' => $dateStr,
                'status' => 'alpha',
                'note' => 'Ditandai Alpha otomatis oleh sistem.',
            ]);
            $count++;
        }

        return $count;
    }
}
