<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'restaurant_id', 'plan', 'amount', 'currency',
        'payment_method', 'transaction_id', 'status',
        'starts_at', 'expires_at',
    ];

    protected $casts = [
        'amount'     => 'decimal:2',
        'starts_at'  => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }

    public function isActive(): bool
    {
        return $this->status === 'active' && now()->lt($this->expires_at);
    }
}
