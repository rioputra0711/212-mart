<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index() {
        // Tambahan: Jika sudah login, jangan kasih akses ke halaman login lagi
        if (Auth::check()) {
            if (Auth::user()->roles == 'ADMIN') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home-page');
        }

        return view('pages.auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // --- LOGIKA PEMISAH (ADMIN vs USER) ---
            $user = Auth::user();

            if ($user->roles == 'ADMIN') {
                return redirect()->route('admin.dashboard')->with('success', 'Login Berhasil sebagai Admin!');
            }

            // Jika bukan ADMIN (berarti USER), ke Home Page
            return redirect()->route('home-page')->with('success', 'Login Berhasil, Selamat Belanja!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}