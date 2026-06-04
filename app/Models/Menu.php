<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'warung_id',
        'name',
        'description',
        'price',
        'image',
        'stock',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function warung()
    {
        return $this->belongsTo(Warung::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function variants()
    {
        return $this->hasMany(MenuVariant::class);
    }

    public function sizeVariants()
    {
        return $this->hasMany(MenuVariant::class)->where('type', 'size');
    }

    public function flavorVariants()
    {
        return $this->hasMany(MenuVariant::class)->where('type', 'flavor');
    }

    public function toppingVariants()
    {
        return $this->hasMany(MenuVariant::class)->where('type', 'topping');
    }

    // New variant type relationships
    public function variantOptions()
    {
        return $this->hasMany(MenuVariant::class)->variants();
    }

    public function levels()
    {
        return $this->hasMany(MenuVariant::class)->levels();
    }

    public function addons()
    {
        return $this->hasMany(MenuVariant::class)->addons();
    }

    public function mainVariants()
    {
        return $this->hasMany(MenuVariant::class)->whereIn('type', ['variant', 'level']);
    }

    // New relationships for variant and addon groups
    public function variantGroups()
    {
        return $this->hasMany(VariantGroup::class);
    }

    public function addonGroups()
    {
        return $this->hasMany(AddonGroup::class);
    }

    public function getVariantsWithGroups()
    {
        return $this->variantGroups()->with('availableVariants')->get();
    }

    public function getAddonsWithGroups()
    {
        return $this->addonGroups()->with('availableAddons')->get();
    }

    public function hasVariants(): bool
    {
        return $this->variantGroups()->exists();
    }

    public function hasAddons(): bool
    {
        return $this->addonGroups()->exists();
    }

    public function getBasePrice(): float
    {
        return (float) $this->price;
    }

    public function getFormattedPrice(): string
    {
        return 'Rp' . number_format($this->price, 0, ',', '.');
    }
}
