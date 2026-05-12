<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'orders';

    // --- KONFIGURASI PRIMARY KEY BARU (WAJIB) ---
    protected $primaryKey = 'order_code';
    public $incrementing = false; // Matikan auto-increment karena ini string
    protected $keyType = 'string'; // Tipe datanya string
    // --------------------------------------------

    protected $fillable = [
        'order_code',   
        'user_id',      
        'product_code',   
        'name', 
        'email', 
        'address', 
        'notes', 
        'total_item', 
        'total_price',
        'status',
        'snap_token'    
    ];

    /**
     * Relasi ke Product.
     * Mengambil data produk berdasarkan kode produk.
     */
    public function product()
    {
        // Parameter 2 ('product_id'): Nama kolom di tabel orders
        // Parameter 3 ('product_code'): Nama Primary Key di tabel products
        return $this->belongsTo(Product::class, 'product_code', 'product_code');
    }

    /**
     * Relasi ke User (Customer).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}