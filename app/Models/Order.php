<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
    'user_id',
    'kode_pesanan',
    'total_harga',
    'total_item',
    'tanggal_pickup',
    'jam_pickup',
    'status_pesanan',
    'status_pembayaran',
    'stok_direservasi',
    'metode_pembayaran',
    'xendit_payment_session_id',
    'xendit_payment_id',
    'waktu_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'total_item' => 'integer',
            'stok_direservasi' => 'boolean',
            'tanggal_pickup' => 'date',
            'waktu_pembayaran' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
    public function buyer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
