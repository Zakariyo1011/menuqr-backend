<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Restaurant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'phone', 'email', 'address',
        'logo', 'cover_image', 'currency', 'languages',
        'timezone', 'plan', 'trial_ends_at',
        'subscription_expires_at', 'is_active',
        'telegram_chat_id', 'settings',
    ];

    protected $casts = [
        'languages'               => 'array',
        'settings'                => 'array',
        'is_active'               => 'boolean',
        'trial_ends_at'           => 'datetime',
        'subscription_expires_at' => 'datetime',
    ];

    // ─── RELATIONSHIPS ───────────────────────────────────────────

    public function users()
    {
        return $this->hasMany(RestaurantUser::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function dishes()
    {
        return $this->hasMany(Dish::class);
    }

    public function tables()
    {
        return $this->hasMany(RestaurantTable::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // ─── HELPERS ─────────────────────────────────────────────────

    public function isSubscriptionActive(): bool
    {
        if ($this->trial_ends_at && now()->lt($this->trial_ends_at)) {
            return true;
        }
        return $this->subscription_expires_at
            && now()->lt($this->subscription_expires_at);
    }

    public function hasPlan(string $plan): bool
    {
        $hierarchy = ['starter' => 1, 'pro' => 2, 'business' => 3];
        return ($hierarchy[$this->plan] ?? 0) >= ($hierarchy[$plan] ?? 0);
    }

    // Logo URL
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset($this->logo) : null;
    }
}