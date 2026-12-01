<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Kehadiran Peserta Magang — KPU Kota Ternate</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 11px; color: #1F2937; margin: 15px; }
        h1 { font-size: 16px; text-align: center; margin-bottom: 2px; }
        .subtitle { text-align: center; color: #6B7280; font-size: 10px; margin-bottom: 14px; }
        .meta { font-size: 10px; color: #6B7280; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #D1D5DB; padding: 5px 7px; text-align: left; }
        th { background-color: #F3F4F6; font-size: 10px; text-transform: uppercase; font-weight: 600; }
        .status-hadir { color: #047857; } .status-terlambat { color: #B45309; } .status-alpha { color: #DC2626; }
        .footer { text-align: center; margin-top: 20px; font-size: 9px; color: #9CA3AF; }
    </style>
</head>
<body>
    <h1>Rekap Kehadiran Peserta Magang</h1>
    <p class="subtitle">Komisi Pemilihan Umum Kota Ternate</p>

    <div class="meta">
        <strong>Dicetak:</strong> {{ now()->translatedFormat('d F Y H:i') }} WIT
        @if (! empty($filters['start_date']))
            &middot; <strong>Periode:</strong> {{ $filters['start_date'] }} s/d {{ $filters['end_date'] ?? 'hari ini' }}
        @endif
        @if (! empty($filters['status']))
            &middot; <strong>Status:</strong> {{ ucfirst($filters['status']) }}
        @endif
        @if (! empty($filters['institution']))
            &middot; <strong>Instansi:</strong> {{ $filters['institution'] }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>NIM/NIS</th>
                <th>Instansi</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->date?->format('d/m/Y') }}</td>
                    <td>{{ $row->user?->name }}</td>
                    <td>{{ $row->user?->intern?->nim_nis ?? '-' }}</td>
                    <td>{{ $row->user?->intern?->institution ?? '-' }}</td>
                    <td>{{ $row->check_in ?? '-' }}</td>
                    <td>{{ $row->check_out ?? '-' }}</td>
                    <td class="status-{{ $row->status }}">{{ ucfirst($row->status) }}</td>
                    <td>{{ $row->note ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="footer">Dokumen ini digenerate otomatis oleh Sistem Absensi Magang KPU Kota Ternate.</p>
</body>
</html>
