<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RestaurantTable extends Model
{
    protected $table = 'tables';

    protected $fillable = [
        'restaurant_id', 'name', 'capacity', 'qr_token', 'zone', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($table) {
            $table->qr_token = Str::uuid();
        });
    }

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function orders()     { return $this->hasMany(Order::class, 'table_id'); }

    // QR kod URL — mijoz shu linkni ko'radi
    public function getQrUrlAttribute(): string
    {
        return config('app.frontend_url') . '/menu/' . $this->qr_token;
    }
}
