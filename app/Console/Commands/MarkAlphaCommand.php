<?php

namespace App\Console\Commands;

use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkAlphaCommand extends Command
{
    protected $signature = 'app:mark-alpha {--date= : Tanggal target (YYYY-MM-DD), default hari ini}';

    protected $description = 'Menandai peserta magang yang tidak absen dan tidak izin sebagai Alpha';

    public function handle(AttendanceService $attendanceService): int
    {
        $dateInput = $this->option('date');
        $date = $dateInput ? Carbon::parse($dateInput) : now();

        $count = $attendanceService->markAlphaForDate($date);

        $this->info("Selesai: {$count} peserta ditandai Alpha pada tanggal {$date->toDateString()}.");

        return self::SUCCESS;
    }
}
