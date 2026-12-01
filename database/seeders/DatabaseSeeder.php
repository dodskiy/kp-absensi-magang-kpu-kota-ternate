<?php

namespace Database\Seeders;

use App\Models\Intern;
use App\Models\OfficeSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@kpu-ternate.go.id'],
            [
                'name' => 'Admin Kepegawaian KPU',
                'username' => 'admin',
                'password' => Hash::make('kputernate123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $pembimbing = User::updateOrCreate(
            ['email' => 'pembimbing@kpu-ternate.go.id'],
            [
                'name' => 'Budi Santoso, S.Kom',
                'username' => 'pembimbing1',
                'password' => Hash::make('kputernate123'),
                'role' => 'pembimbing',
                'is_active' => true,
            ]
        );

        $peserta = User::updateOrCreate(
            ['email' => 'peserta@kpu-ternate.go.id'],
            [
                'name' => 'Ahmad Fauzi',
                'username' => '202301001',
                'password' => Hash::make('kputernate123'),
                'role' => 'peserta',
                'is_active' => true,
            ]
        );

        Intern::updateOrCreate(
            ['user_id' => $peserta->id],
            [
                'supervisor_id' => $pembimbing->id,
                'nim_nis' => '202301001',
                'institution' => 'Universitas Khairun Ternate',
                'major' => 'Teknik Informatika',
                'phone' => '081234567890',
                'start_date' => now()->subDays(14)->toDateString(),
                'end_date' => now()->addMonths(2)->toDateString(),
            ]
        );

        OfficeSetting::current();
    }
}
