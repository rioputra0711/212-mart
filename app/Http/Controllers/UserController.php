<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user terdaftar.
     */
    public function index()
    {
        // Ambil semua data user, urutkan dari yang terbaru
        $users = User::orderBy('created_at', 'desc')->get();
        
        return view('pages.user.index', compact('users'));
    }

    /**
     * Hapus User (Opsional, jaga-jaga kalau ada user spam)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Cegah Admin menghapus dirinya sendiri
        if ($user->id == auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }
}