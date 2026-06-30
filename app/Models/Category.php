<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'restaurant_id', 'menu_id', 'name',
        'icon', 'image', 'order', 'is_active',
    ];

    protected $casts = [
        'name'      => 'array',
        'is_active' => 'boolean',
        'order'     => 'integer',
    ];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function menu()       { return $this->belongsTo(Menu::class); }
    public function dishes()     { return $this->hasMany(Dish::class)->orderBy('order'); }

    public function translate(string $field, string $lang = 'uz'): string
    {
        $data = $this->$field ?? [];
        return $data[$lang] ?? $data['uz'] ?? '';
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
