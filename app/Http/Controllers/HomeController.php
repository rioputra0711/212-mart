<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama marketplace (sisi pembeli).
     */
    public function index()
    {
        // 1. Mengambil semua produk beserta kategorinya
        $products = Product::with('category')->get(); 
        
        // 2. Mengirimkan variable $products ke view pages.home
        return view('pages.home', compact('products'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}