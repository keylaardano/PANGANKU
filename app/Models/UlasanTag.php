<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanTag extends Model
{
    protected $table = 'ulasan_tags';

    protected $fillable = [
        'ulasan_id',
        'tag',
    ];

    public function ulasan()
    {
        return $this->belongsTo(Ulasan::class, 'ulasan_id');
    }
}