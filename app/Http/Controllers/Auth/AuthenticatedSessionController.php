<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required',
        ]);

        // Cari siswa berdasarkan NIS
        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return back()->withErrors([
                'nis' => 'NIS atau password salah.',
            ]);
        }

        // Login pakai guard siswa
        Auth::guard('siswa')->login($siswa);

        // Redirect sesuai role
        if ($siswa->role === 'ketua_kelas') {
            return redirect()->route('dashboard.kelas');
        } elseif ($siswa->role === 'ketua_hari') {
            return redirect()->route('dashboard.hari');
        }

        // Default kalau role tidak cocok
        return redirect()->route('login')->withErrors([
            'nis' => 'Role tidak valid.',
        ]);
    }

    /**
     * Logout
     */
    public function destroy(Request $request)
    {
        Auth::guard('siswa')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
