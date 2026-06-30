<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class RestaurantUser extends Authenticatable
{
    use HasApiTokens, SoftDeletes;

    protected $fillable = [
        'restaurant_id', 'name', 'email', 'phone',
        'password', 'role', 'is_active', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_active'     => 'boolean',
        'last_login_at' => 'datetime',
        'password'      => 'hashed',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function isOwner(): bool  { return $this->role === 'owner'; }
    public function isChef(): bool   { return $this->role === 'chef'; }
    public function isWaiter(): bool { return $this->role === 'waiter'; }
}

