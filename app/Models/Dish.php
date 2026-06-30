<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dish extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'restaurant_id', 'category_id', 'name', 'description',
        'price', 'old_price', 'photo', 'photos', 'calories',
        'weight', 'cooking_time', 'allergens', 'labels',
        'is_available', 'is_featured', 'order',
    ];

    protected $casts = [
        'name'         => 'array',
        'description'  => 'array',
        'photos'       => 'array',
        'allergens'    => 'array',
        'labels'       => 'array',
        'price'        => 'decimal:2',
        'old_price'    => 'decimal:2',
        'is_available' => 'boolean',
        'is_featured'  => 'boolean',
    ];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function category()   { return $this->belongsTo(Category::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    public function translate(string $field, string $lang = 'uz'): string
    {
        $data = $this->$field ?? [];
        return $data[$lang] ?? $data['uz'] ?? '';
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset($this->photo) : null;
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (!$this->old_price || $this->old_price <= $this->price) return null;
        return round((($this->old_price - $this->price) / $this->old_price) * 100);
    }
}
