<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [
        'order_id',
        'merchant_id',
        'user_id',
        'rating',
        'kualitas',
        'kecepatan',
        'pelayanan',
        'komentar',
        'dibalas',
        'balasan',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'kualitas' => 'integer',
            'kecepatan' => 'integer',
            'pelayanan' => 'integer',
            'dibalas' => 'boolean',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags()
    {
        return $this->hasMany(UlasanTag::class, 'ulasan_id');
    }

    public function fotos()
    {
        return $this->hasMany(UlasanFoto::class, 'ulasan_id');
    }
}