<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'restaurant_id', 'table_id', 'guest_name', 'guest_phone',
        'guests_count', 'date', 'time', 'duration', 'status', 'note',
    ];

    protected $casts = [
        'date'         => 'date',
        'guests_count' => 'integer',
        'duration'     => 'integer',
    ];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function table()      { return $this->belongsTo(RestaurantTable::class, 'table_id'); }
}

