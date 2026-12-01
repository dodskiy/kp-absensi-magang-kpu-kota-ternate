<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $attendances) {}

    public function collection(): Collection
    {
        return $this->attendances;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Peserta',
            'NIM/NIS',
            'Asal Instansi',
            'Jam Masuk (WIT)',
            'Jam Pulang (WIT)',
            'Status',
            'Catatan',
        ];
    }

    public function map($attendance): array
    {
        return [
            $attendance->date?->format('Y-m-d'),
            $attendance->user?->name ?? '-',
            $attendance->user?->intern?->nim_nis ?? '-',
            $attendance->user?->intern?->institution ?? '-',
            $attendance->check_in ?? '-',
            $attendance->check_out ?? '-',
            $attendance->statusLabel(),
            $attendance->note ?? '-',
        ];
    }
}
