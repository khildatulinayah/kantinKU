<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'queue_number',
        'total_price',
        'status',
        'notes'
    ];

    protected $casts = [
        'total_price' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'order_items')
            ->withPivot('quantity', 'price');
    }

    public static function generateQueueNumber()
    {
        $today = now()->format('Ymd');
        $lastOrder = self::whereDate('created_at', today())
            ->orderBy('queue_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = intval(substr($lastOrder->queue_number, -3));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'A' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    // Calculate total price including variants and addons
    public function getCalculatedTotal(): float
    {
        $total = 0;
        
        foreach ($this->orderItems as $item) {
            $total += $item->getFinalTotal();
        }
        
        return $total;
    }

    // Update total price based on order items
    public function updateTotalPrice(): void
    {
        $this->total_price = $this->getCalculatedTotal();
        $this->save();
    }

    // Get formatted total price
    public function getFormattedTotal(): string
    {
        return 'Rp' . number_format($this->total_price, 0, ',', '.');
    }

    // Check if order has items with variants
    public function hasVariants(): bool
    {
        return $this->orderItems()->whereHas('variantItems')->exists();
    }

    // Check if order has items with addons
    public function hasAddons(): bool
    {
        return $this->orderItems()->whereHas('addonItems')->exists();
    }

    // Get order items with variants and addons loaded
    public function getOrderItemsWithDetails()
    {
        return $this->orderItems()
            ->with(['menu', 'variantItems', 'addonItems'])
            ->get();
    }
}
