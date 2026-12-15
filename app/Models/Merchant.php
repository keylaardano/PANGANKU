<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Merchant extends Authenticatable
{
    use HasFactory;

    protected $table = 'merchants';

    protected $fillable = [
        'nama_merchant',
        'email',
        'no_hp',
        'password',
        'foto_toko',
        'deskripsi',
        'kota',
        'kecamatan',
        'alamat_lengkap',
        'google_place_id',
        'latitude',
        'longitude',
        'profil_toko_lengkap',
        'google_id',
        'verifikasi_email',
        'nama_pemilik',
        'kategori_toko',
        'jam_buka',
        'foto_sampul',
        'toko_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'toko_aktif' => 'boolean',
            'profil_toko_lengkap' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'verifikasi_email' => 'datetime',
        ];
    }

    // Render the saved image without a second HTTP request or storage symlink.
    public function profileImageDataUri(string $kind = 'photo'): ?string
    {
        if (!in_array($kind, ['photo', 'cover'], true)) {
            return null;
        }
        $path = $kind === 'photo' ? $this->foto_toko : $this->foto_sampul;
        if (!$path) {
            return null;
        }
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if (!$disk->exists($path)) {
            return null;
        }
        $bytes = $disk->get($path);
        $info = is_string($bytes) ? @getimagesizefromstring($bytes) : false;
        if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        return 'data:'.$info['mime'].';base64,'.base64_encode($bytes);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'merchant_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'merchant_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'merchant_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'merchant_id');
    }

    public function scans()
    {
        return $this->hasMany(ProductScan::class, 'merchant_id');
    }
}
