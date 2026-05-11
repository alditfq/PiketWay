<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nis' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 🔑 Redirect ke dashboard sesuai role
            if ($user->role === 'ketua_kelas') {
                return redirect()->route('dashboard.kelas');
            } elseif ($user->role === 'ketua_hari') {
                return redirect()->route('dashboard.hari');
            } else {
                return redirect()->route('dashboard.kelas');
            }
        }

        return back()->withErrors([
            'nis' => 'NIS atau password salah.',
        ]);
    }



    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
