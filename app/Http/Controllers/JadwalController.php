<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Helpers\ActivityHelper;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with(['ketuaHari', 'siswaBawahan'])->latest()->get();

        $ketuaHaris = Siswa::where('role', 'ketua_hari')->get();
        $siswas = Siswa::where('role', 'siswa')->get();

        return view('jadwal.index', compact('jadwals', 'ketuaHaris', 'siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required',
            'ketua_hari_id' => 'required',
            'siswa_bawahan' => 'required|array',
        ]);

        $jadwal = Jadwal::create([
            'hari' => $request->hari,
            'ketua_hari_id' => $request->ketua_hari_id,
        ]);

        // simpan siswa bertugas
    $jadwal->siswaBawahan()->attach($request->siswa_bawahan);

    return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit(Jadwal $jadwal)
    {
        $ketuaHaris = Siswa::where('role', 'ketua_hari')->get();
        $siswas = Siswa::where('role', 'siswa')->get();
        return view('jadwal.edit', compact('jadwal', 'ketuaHaris', 'siswas'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'ketua_hari_id' => 'required|exists:siswas,id',
            'siswa_bawahan' => 'required|array',
        ]);

        $jadwal->update([
            'ketua_hari_id' => $request->ketua_hari_id,
        ]);

        $jadwal->siswaBawahan()->sync($request->siswa_bawahan);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    public function lihatMingguan()
    {
        $jadwals = Jadwal::with(['ketuaHari', 'siswaBawahan'])->get();

        return view('jadwal.mingguan', compact('jadwals'));
    }
}
