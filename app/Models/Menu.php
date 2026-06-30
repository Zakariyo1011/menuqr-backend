<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['restaurant_id', 'name', 'is_active', 'is_default'];

    protected $casts = [
        'name'       => 'array',
        'is_active'  => 'boolean',
        'is_default' => 'boolean',
    ];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function categories() { return $this->hasMany(Category::class); }

    // Tarjima qilish: $menu->translate('name', 'uz')
    public function translate(string $field, string $lang = 'uz'): string
    {
        $data = $this->$field ?? [];
        return $data[$lang] ?? $data['uz'] ?? '';
    }
}
