<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_item_id',
        'menu_variant_id',
        'variant_price'
    ];

    protected $casts = [
        'variant_price' => 'decimal:2'
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class, 'menu_variant_id');
    }

    public function getFormattedPrice(): string
    {
        return 'Rp' . number_format($this->variant_price, 0, ',', '.');
    }
}
