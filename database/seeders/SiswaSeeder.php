<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        // Ketua Kelas
        Siswa::create([
            'nama' => 'Aldy Taufiq Rizki',
            'nis' => '151515',
            'role' => 'ketua_kelas',
            'password' => Hash::make('password123'),
        ]);

        // Ketua Hari
        Siswa::create([
            'nama' => 'Budi Santoso',
            'nis' => '151516',
            'role' => 'ketua_hari',
            'password' => Hash::make('password123'),
        ]);

        // Siswa Regular 1
        Siswa::create([
            'nama' => 'Ahmad Hidayat',
            'nis' => '151517',
            'role' => 'siswa',
            'password' => Hash::make('password123'),
        ]);

        // Siswa Regular 2
        Siswa::create([
            'nama' => 'Siti Nurhaliza',
            'nis' => '151518',
            'role' => 'siswa',
            'password' => Hash::make('password123'),
        ]);

        // Siswa Regular 3
        Siswa::create([
            'nama' => 'Rendi Pratama',
            'nis' => '151519',
            'role' => 'siswa',
            'password' => Hash::make('password123'),
        ]);
    }
}
