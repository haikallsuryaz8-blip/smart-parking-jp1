<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if (!$user->status_aktif) {
                Auth::logout();
                return back()->with('error', 'Akun Anda dinonaktifkan oleh Administrator!');
            }

            $request->session()->regenerate();
            LogAktivitas::create([
                'id_user' => $user->id,
                'aktivitas' => "User {$user->username} ({$user->role}) login ke Smart Parking",
                'waktu_aktivitas' => now(),
            ]);

            return $this->redirectByRole($user->role);
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            LogAktivitas::create([
                'id_user' => Auth::id(),
                'aktivitas' => "User " . Auth::user()->username . " logout dari sistem",
                'waktu_aktivitas' => now(),
            ]);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.transaksi'),
            'owner' => redirect()->route('owner.rekap'),
            default => redirect()->route('login'),
        };
    }
}
