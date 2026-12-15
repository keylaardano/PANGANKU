<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'ikon',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
