<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'ulasan';

    protected $fillable = ['order_id', 'merchant_id', 'user_id', 'rating', 'kualitas', 'kecepatan', 'pelayanan', 'komentar', 'dibalas', 'balasan'];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
