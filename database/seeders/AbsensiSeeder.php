<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Absensi;
use App\Models\Laporan;
use App\Models\Siswa;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua laporan yg sudah ada
        $laporans = Laporan::all();
        $siswas   = Siswa::where('role', 'siswa')->get();

        foreach ($laporans as $laporan) {
            foreach ($siswas as $siswa) {
                Absensi::create([
                    'laporan_id' => $laporan->id,
                    'siswa_id'   => $siswa->id,
                    'status'     => collect(['Hadir', 'Izin', 'Tidak Hadir'])->random(),
                    'alasan'     => fake()->boolean(40) ? fake()->sentence(3) : null,
                ]);
            }
        }
    }
}
