<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'restaurant_id', 'table_id', 'order_number', 'status',
        'subtotal', 'discount', 'total', 'payment_method',
        'payment_status', 'note', 'served_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total'    => 'decimal:2',
    ];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function table()      { return $this->belongsTo(RestaurantTable::class, 'table_id'); }
    public function items()      { return $this->hasMany(OrderItem::class); }
    public function servedBy()   { return $this->belongsTo(RestaurantUser::class, 'served_by'); }

    // Keyingi order raqami: #001, #002...
    public static function nextNumber(int $restaurantId): string
    {
        $last = static::where('restaurant_id', $restaurantId)
            ->whereDate('created_at', today())
            ->count();
        return '#' . str_pad($last + 1, 3, '0', STR_PAD_LEFT);
    }

    public function isNew(): bool       { return $this->status === 'new'; }
    public function isPreparing(): bool { return $this->status === 'preparing'; }
    public function isReady(): bool     { return $this->status === 'ready'; }
}
