<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:20|unique:siswas,nis',
            'role' => 'required|string|in:siswa,ketua_hari,ketua_kelas',
            'password' => 'nullable|string|min:6',
        ]);

        if ($request->role === 'ketua_kelas') {
            Siswa::where('role', 'ketua_kelas')->update(['role' => 'siswa']);
        }

        $siswa = new Siswa();
        $siswa->nama = $request->nama;
        $siswa->nis = $request->nis;
        $siswa->role = $request->role;

        if ($request->role !== 'siswa') {
            $siswa->password = Hash::make($request->password ?? '123456');
        }

        $siswa->save();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:20|unique:siswas,nis,' . $siswa->id,
            'role' => 'required|string|in:siswa,ketua_hari,ketua_kelas',
            'password' => 'nullable|string|min:6',
        ]);

        if ($request->role === 'ketua_kelas') {
            Siswa::where('role', 'ketua_kelas')
                ->where('id', '!=', $siswa->id)
                ->update(['role' => 'siswa']);
        }

        $siswa->nama = $request->nama;
        $siswa->nis = $request->nis;
        $siswa->role = $request->role;

        if ($request->role !== 'siswa' && $request->filled('password')) {
            $siswa->password = Hash::make($request->password);
        }

        $siswa->save();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
