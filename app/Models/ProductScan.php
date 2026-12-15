<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductScan extends Model
{
    protected $table = 'product_scans';

    protected $fillable = ['merchant_id', 'product_id', 'nama_produk', 'foto_atas', 'foto_kanan', 'foto_kiri', 'grade', 'skor_kualitas', 'catatan_ai', 'durasi_simpan_jam', 'waktu_scan', 'status', 'kondisi_visual', 'rekomendasi_ai', 'hasil_analisis', 'model_ai'];

    protected $casts = ['hasil_analisis' => 'array', 'data_penjual' => 'array'];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
