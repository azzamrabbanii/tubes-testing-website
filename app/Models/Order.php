<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'total_price',
        'status',
    ];

    // Hubungan: Order ini milik siapa?
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Hubungan: Order ini membeli produk apa?
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
