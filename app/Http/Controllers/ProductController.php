<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk (Halaman CRUD Produk).
     */
    public function index()
    {
        // Mengambil produk dengan relasi kategorinya
        $products = Product::with('category')->get();
        // Mengambil semua kategori untuk dropdown di Modal Tambah
        $categories = Category::all();
        
        return view('pages.product.index', compact('products', 'categories'));
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name'        => 'required|string|max:255',
            'category_code'       => 'required|exists:categories,category_code', 
            'price'               => 'required|numeric',
            'stock'               => 'required|numeric',
            'product_image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'product_description' => 'required',
        ]);

        // LOGIKA KODE OTOMATIS 5 DIGIT (Misal: 01005)
        $catCode = $request->category_code;
        
        // Hitung jumlah produk yang punya kode kategori ini
        $countProduct = Product::where('category_code', $catCode)->count();
        $urutan = $countProduct + 1;
        
        // Format urutan jadi 3 digit (001)
        $urutanCode = str_pad($urutan, 3, '0', STR_PAD_LEFT);
        
        // Gabung: Kode Kategori + Urutan
        $finalCode = $catCode . $urutanCode;

        // Upload Gambar
        $imagePath = $request->file('product_image')->store('products', 'public');

        Product::create([
            'product_code'        => $finalCode, 
            'category_code'       => $catCode,
            'product_name'        => $request->product_name,
            'price'               => $request->price,
            'stock'               => $request->stock,
            'product_image'       => $imagePath,
            'product_description' => $request->product_description,
        ]);

        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan: ' . $finalCode);
    }

    /**
     * Form Edit Produk.
     */
    public function edit(string $id) 
    {
        // $id di sini adalah product_code
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('pages.product.edit', compact('product', 'categories'));
    }

    /**
     * Proses Update Produk.
     */
    public function update(Request $request, string $id) 
    {
        $product = Product::findOrFail($id);
        
        $request->validate([ 
            'product_name' => 'required', 
            'category_code' => 'required|exists:categories,category_code', 
            'price' => 'required|numeric', 
            'stock' => 'required|numeric', 
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'product_description' => 'required', 
        ]);

        $data = [ 
            'category_code' => $request->category_code, 
            'product_name' => $request->product_name, 
            'price' => $request->price, 
            'stock' => $request->stock, 
            'product_description' => $request->product_description, 
        ];

        // Cek jika ada gambar baru
        if ($request->hasFile('product_image')) { 
            // Hapus gambar lama
            if ($product->product_image) { 
                Storage::disk('public')->delete($product->product_image);
            } 
            // Upload gambar baru
            $data['product_image'] = $request->file('product_image')->store('products', 'public');
        } 

        $product->update($data);
        return redirect()->route('product.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Hapus Produk.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Hapus file gambar fisik
        if ($product->product_image) {
            Storage::disk('public')->delete($product->product_image);
        }
        
        $product->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }

    // ==========================================================
    // BAGIAN MANAJEMEN STOK (WAJIB ADA)
    // ==========================================================

    /**
     * 1. Menampilkan Halaman Manajemen Stok
     * Mengatasi Error: Call to undefined method stockIndex()
     */
    public function stockIndex()
    {
        // Urutkan produk berdasarkan stok paling sedikit 
        $products = Product::orderBy('stock', 'asc')->get(); 
        return view('pages.stock.index', compact('products'));
    }

    /**
     * 2. Proses Update Stok (Tambah/Kurang)
     */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'penambahan' => 'required|numeric'
        ]);

        // Cari produk berdasarkan product_code ($id)
        $product = Product::where('product_code', $id)->firstOrFail();


        // Inputan bisa positif (nambah) atau negatif (kurang)
        $product->stock = $product->stock + $request->penambahan;

        // Cegah minus
        if ($product->stock < 0) {
            $product->stock = 0;
        }

        $product->save();

        return redirect()->back()->with('success', 'Stok berhasil diperbarui!');
    }
}