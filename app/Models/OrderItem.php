<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'menu_id',
        'quantity',
        'price',
        'notes',
        'variant_total',
        'addon_total',
        'final_price'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'variant_total' => 'decimal:2',
        'addon_total' => 'decimal:2',
        'final_price' => 'decimal:2'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function variants()
    {
        return $this->hasMany(OrderItemVariant::class);
    }

    public function variantItems()
    {
        return $this->belongsToMany(Variant::class, 'order_item_variants', 'order_item_id', 'menu_variant_id')
            ->withPivot('variant_price')
            ->withTimestamps();
    }

    public function addons()
    {
        return $this->hasMany(OrderItemAddon::class);
    }

    public function addonItems()
    {
        return $this->belongsToMany(Addon::class, 'order_item_addons')
            ->withPivot('price')
            ->withTimestamps();
    }

    // Calculate totals
    public function getSubtotal(): float
    {
        return $this->price * $this->quantity;
    }

    public function getVariantTotal(): float
    {
        return $this->variant_total * $this->quantity;
    }

    public function getAddonTotal(): float
    {
        return $this->addon_total * $this->quantity;
    }

    public function getFinalTotal(): float
    {
        return $this->final_price * $this->quantity;
    }

    public function getFormattedFinalPrice(): string
    {
        return 'Rp' . number_format($this->getFinalTotal(), 0, ',', '.');
    }

    // Get display name with variants
    public function getDisplayName(): string
    {
        $name = $this->menu->name;
        
        if ($this->variantItems->isNotEmpty()) {
            $variantNames = $this->variantItems->pluck('name')->implode(', ');
            $name .= " ({$variantNames})";
        }
        
        return $name;
    }
}
