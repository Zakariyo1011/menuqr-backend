<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'dish_id', 'dish_name', 'dish_price',
        'quantity', 'total', 'note', 'status',
    ];

    protected $casts = [
        'dish_price' => 'decimal:2',
        'total'      => 'decimal:2',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function dish()  { return $this->belongsTo(Dish::class); }
}

