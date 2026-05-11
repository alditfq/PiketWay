<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal;
use App\Models\Siswa;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil beberapa siswa random
        $siswa = Siswa::inRandomOrder()->take(5)->pluck('id');

        // Buat jadwal untuk hari ini
        $jadwal = Jadwal::create([
    'tanggal' => now()->toDateString(),
    'ketua_hari_id' => Siswa::inRandomOrder()->first()->id, // ambil siswa random buat ketua
]);



        // Hubungkan siswa ke jadwal (tabel pivot)
        $jadwal->siswaBawahan()->attach($siswa);
    }
}
