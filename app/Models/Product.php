<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'price',
        'condition',
        'stock',
    ];

    // Hubungan: Satu produk bisa masuk ke banyak data transaksi order
    public function orders()
    {
        return $this->hasMany(Order::class, 'product_id');
    }
}
