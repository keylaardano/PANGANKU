<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $primaryKey = 'id';

    protected $keyType = 'int';

    public $incrementing = true;

    public $timestamps = true;

    protected $fillable = [
        'merchant_id',
        'category_id',
        'nama_produk',
        'deskripsi',
        'stok',
        'satuan',
        'kondisi_penyimpanan',
        'harga_normal',
        'harga_jual',
        'grade',
        'skor_kualitas',
        'catatan_ai',
        'durasi_simpan_jam',
        'waktu_scan',
        'batas_konsumsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'decimal:2',
            'harga_normal' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'skor_kualitas' => 'decimal:2',
            'durasi_simpan_jam' => 'integer',
            'waktu_scan' => 'datetime',
            'batas_konsumsi' => 'datetime',
        ];
    }

     
    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id');
    }

     
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

     
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id')
            ->orderBy('id');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
