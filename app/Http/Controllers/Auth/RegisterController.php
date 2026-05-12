<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman form registrasi.
     */
    public function index()
    {

        if (Auth::check()) {
            if (Auth::user()->roles == 'ADMIN') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home-page');
        }

        return view('pages.auth.register');
    }

    /**
     * Memproses pendaftaran user baru.
     */
    public function register(RegisterRequest $request)
    {
        // Mengambil data yang telah divalidasi dari RegisterRequest
        $validated = $request->validated();

        // Membuat user baru di database
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            // Mengenkripsi password agar aman di database
            'password' => bcrypt($validated['password']),
            'roles'    => 'USER', // <--- PENTING: Set otomatis jadi Customer
        ]);

        // Secara otomatis login menggunakan akun yang baru dibuat
        Auth::login($user);

        // Mengarahkan ke HOME PAGE (Marketplace)
        // Sebelumnya: return redirect()->route('admin.dashboard')...
        return redirect()->route('home-page')->with('success', 'Registrasi berhasil! Selamat berbelanja.');
    }
}