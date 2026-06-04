<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'name',
        'type',
        'price',
        'stock',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function orderItemVariants()
    {
        return $this->hasMany(OrderItemVariant::class);
    }

    // Scope untuk tipe variant
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    // Scopes for specific variant types
    public function scopeVariants($query)
    {
        return $query->where('type', 'variant');
    }

    public function scopeLevels($query)
    {
        return $query->where('type', 'level');
    }

    public function scopeAddons($query)
    {
        return $query->where('type', 'addon');
    }

    // Check if variant allows multiple selection
    public function allowsMultipleSelection()
    {
        return $this->type === 'addon';
    }

    public function isVariantType()
    {
        return $this->type === 'variant';
    }

    public function isLevelType()
    {
        return $this->type === 'level';
    }
}
