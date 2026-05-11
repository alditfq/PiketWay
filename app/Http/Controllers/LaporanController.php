<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Laporan;
use App\Models\Absensi;
use App\Models\Jadwal;

class LaporanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login dulu!');
        }

        $hariIni = strtolower(now()->locale('id')->translatedFormat('l'));
        // hasil: "senin", "selasa", dll sesuai enum

        $jadwal = Jadwal::with(['siswaBawahan'])
            ->where('hari', $hariIni)
            ->first();
        $siswa = $jadwal ? $jadwal->siswaBawahan : collect();

        // riwayat laporan
        $riwayat = Laporan::with(['ketuaHari', 'absensis.siswa'])
            ->orderBy('tanggal', 'desc')
            ->with('absensis')
            ->get();

        return view('laporan.harian', compact('siswa', 'riwayat', 'hariIni'));
    }


    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login dulu!');
        }

        $hariIni = strtolower(now()->locale('id')->translatedFormat('l'));

        $jadwal = Jadwal::where('hari', $hariIni)->first();

        if (!$jadwal) {
            return redirect()->back()->with('error', 'Tidak ada jadwal untuk hari ini!');
        }

        // Simpan laporan utama
        $laporan = Laporan::create([
            'tanggal'       => now()->toDateString(), // masih boleh ada di tabel `laporans`
            'catatan'       => $request->catatan,
            'user_id'       => auth()->id(),
            'ketua_hari_id' => $jadwal->ketua_hari_id, // ambil dari jadwal ketua hari
        ]);

        foreach ($request->status as $siswaId => $status) {
            Absensi::create([
                'laporan_id' => $laporan->id,
                'siswa_id'   => $siswaId,
                'status'     => $status,
                'alasan'     => $request->alasan[$siswaId] ?? null,
            ]);
        }

        return back()->with('success', 'Laporan berhasil disimpan!');
    }

    public function rekap(Request $request)
    {
        $query = Laporan::query()->orderBy('tanggal', 'desc');

        if ($request->start_date) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        if ($request->siswa_id || $request->status) {
            $query->whereHas('absensis', function ($q) use ($request) {
                if ($request->siswa_id) {
                    $q->where('siswa_id', $request->siswa_id);
                }
                if ($request->status) {
                    $q->where('status', $request->status);
                }
            });
        }

        $query->with([
            'ketuaHari',
            'absensis' => function ($q) use ($request) {
                if ($request->siswa_id) {
                    $q->where('siswa_id', $request->siswa_id);
                }
                if ($request->status) {
                    $q->where('status', $request->status);
                }
                $q->with('siswa');
            }
        ]);

        $laporans = $query->get();
        $siswas = \App\Models\Siswa::all();

        return view('laporan.rekap', compact('laporans', 'siswas'));
    }



    public function today()
    {
        $riwayat = Laporan::with(['absensis'])
            ->whereDate('tanggal', today())
            ->get();

        return view('laporan.today', compact('riwayat'));
    }
}
