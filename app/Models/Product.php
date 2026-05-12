<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    // --- KONFIGURASI PRIMARY KEY BARU (WAJIB) ---
    // Karena kita pakai 'product_code' (String) sebagai Primary Key.
    protected $primaryKey = 'product_code'; 
    public $incrementing = false; // Matikan auto-increment
    protected $keyType = 'string'; // Tipe datanya string
    // --------------------------------------------

    protected $fillable = [
        'product_code',       // <--- Kode 5 Digit (01005)
        'category_code',        // <--- Kode Kategori (01)
        'product_name',
        'price',
        'stock',
        'product_image',
        'product_description'
    ];

    /**
     * Relasi ke Model Category.
     */
    public function category()
    {
        // Parameter 2 ('category_id'): Nama kolom di tabel products
        // Parameter 3 ('category_code'): Nama Primary Key di tabel categories
        return $this->belongsTo(Category::class, 'category_code', 'category_code');
    }
}