<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        ActivityLog::insert([
            [
                'user_id'    => 4, // pastikan ada user dengan id=1
                'aksi'       => 'Login Sistem',
                'deskripsi'  => 'User berhasil login ke aplikasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id'    => 5,
                'aksi'       => 'Membuat Laporan Piket',
                'deskripsi'  => 'Laporan piket tanggal ' . now()->toDateString() . ' berhasil dibuat',
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ],
            [
                'user_id'    => 10, // kalau ada user lain
                'aksi'       => 'Mengubah Jadwal Piket',
                'deskripsi'  => 'Perubahan jadwal minggu depan',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
        ]);
    }
}
