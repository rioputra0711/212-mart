<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\SoftDeletes; 
 
class Category extends Model
{
    use HasFactory, SoftDeletes;

    // 1. Beritahu nama primary key baru
    protected $primaryKey = 'category_code';

    // 2. Matikan auto-increment (karena kita input manual misal '01')
    public $incrementing = false;

    // 3. Beritahu tipe datanya string
    protected $keyType = 'string';

    protected $fillable = [
        'category_code', // <-- Masukkan ini
        'category_name'
    ];
}