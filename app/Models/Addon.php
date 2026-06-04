<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Addon extends Model
{
    protected $fillable = [
        'addon_group_id',
        'name',
        'price',
        'stock',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'stock' => 'integer'
    ];

    public function addonGroup(): BelongsTo
    {
        return $this->belongsTo(AddonGroup::class);
    }

    public function orderItems(): BelongsToMany
    {
        return $this->belongsToMany(OrderItem::class, 'order_item_addons')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function getFormattedPrice(): string
    {
        return 'Rp' . number_format($this->price, 0, ',', '.');
    }

    public function getDisplayName(): string
    {
        if ($this->price > 0) {
            return "{$this->name} (+{$this->getFormattedPrice()})";
        }
        
        return $this->name;
    }

    public function isInStock(): bool
    {
        return $this->stock > 0 && $this->is_available;
    }
}
