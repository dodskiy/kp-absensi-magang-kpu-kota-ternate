<?php

use App\Models\User;
use App\Models\Intern;
use Illuminate\Support\Facades\Hash;

// Update pembimbing -> Pak Andika
$pembimbing = User::where('email', 'pembimbing@kpu-ternate.go.id')->first();
$pembimbing->update(['name' => 'Andika, S.Kom', 'username' => 'pakandika']);

// Update peserta Ahmad Fauzi -> Dodi Pratama
$peserta1 = User::where('email', 'peserta@kpu-ternate.go.id')->first();
$peserta1->update(['name' => 'Dodi Pratama', 'username' => 'dodipratama', 'password' => Hash::make('user123')]);
$peserta1->intern->update(['nim_nis' => '202301001']);

// Buat peserta baru Gibran Hayder
$peserta2 = User::create([
    'name' => 'Gibran Hayder',
    'username' => 'gibranhayder',
    'email' => 'gibran@kpu-ternate.go.id',
    'password' => Hash::make('user123'),
    'role' => 'peserta',
    'is_active' => true,
]);

Intern::create([
    'user_id' => $peserta2->id,
    'supervisor_id' => $pembimbing->id,
    'nim_nis' => '202301002',
    'institution' => 'Universitas Khairun Ternate',
    'major' => 'Teknik Informatika',
    'phone' => '081234567891',
    'start_date' => now()->subDays(14)->toDateString(),
    'end_date' => now()->addMonths(2)->toDateString(),
]);

echo "DONE\n";
User::all()->each(fn($u) => print("[{$u->id}] {$u->name} | {$u->username} | {$u->email} | {$u->role}\n"));
