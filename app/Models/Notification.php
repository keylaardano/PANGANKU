<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = ['merchant_id', 'judul', 'pesan', 'tipe', 'referensi_id', 'referensi_tipe', 'dibaca'];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
