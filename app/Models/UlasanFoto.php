<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanFoto extends Model
{
    protected $table = 'ulasan_fotos';

    protected $fillable = [
        'ulasan_id',
        'path',
    ];

    public function ulasan()
    {
        return $this->belongsTo(Ulasan::class, 'ulasan_id');
    }
}