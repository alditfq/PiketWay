<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;

class DashboardController extends Controller
{
    public function dashboardKelas()
    {
        $user = auth()->user();
        return view('dashboard.kelas', compact('user'));
    }

    public function dashboardHari()
    {
        $user = auth()->user();

        $hariIni = strtolower(now()->locale('id')->translatedFormat('l'));

        $jadwal = Jadwal::with('siswaBawahan')
            ->where('hari', $hariIni)
            ->where('ketua_hari_id', $user->id)
            ->first();

        $tanggalPiket = $jadwal?->hari;

        $bawahan = $jadwal ? $jadwal->siswaBawahan : collect();

        return view('dashboard.hari', compact('user', 'tanggalPiket', 'jadwal', 'bawahan'));
    }
}
