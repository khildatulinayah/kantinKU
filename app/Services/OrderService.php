<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function createOrderFromCart(array $data = []): Order
    {
        return DB::transaction(function () use ($data) {
            $cart = $this->cartService->getCart();
            
            if (empty($cart['items'])) {
                throw new \Exception('Keranjang belanja kosong');
            }

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'queue_number' => Order::generateQueueNumber(),
                'total_price' => 0, // Will be calculated after items are created
                'status' => 'pending',
                'notes' => $data['notes'] ?? null
            ]);

            // Create order items from cart
            $orderItems = $this->cartService->convertCartToOrderItems($order->id);

            // Update order total
            $order->updateTotalPrice();

            // Create payment record
            Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_price,
                'status' => 'pending',
                'method' => $data['method'] ?? $data['payment_method'] ?? 'cash'
            ]);

            return $order->load(['orderItems.menu', 'orderItems.variantItems', 'orderItems.addonItems', 'payment']);
        });
    }

    public function updateOrderStatus(Order $order, string $status): Order
    {
        $validStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled'];
        
        if (!in_array($status, $validStatuses)) {
            throw new \InvalidArgumentException('Status tidak valid');
        }

        $order->update(['status' => $status]);

        // Update payment status if order is completed
        if ($status === 'completed') {
            $order->payment->update(['status' => 'paid']);
        }

        return $order->fresh();
    }

    public function addOrderItem(Order $order, array $itemData): OrderItem
    {
        return DB::transaction(function () use ($order, $itemData) {
            $menu = \App\Models\Menu::findOrFail($itemData['menu_id']);
            
            // Calculate pricing
            $pricing = $this->cartService->pricingService->calculatePrice(
                $menu,
                $itemData['variant_ids'] ?? [],
                $itemData['addon_ids'] ?? [],
                $itemData['quantity'] ?? 1
            );

            // Create order item
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'quantity' => $itemData['quantity'] ?? 1,
                'price' => $pricing['base_price'],
                'notes' => $itemData['notes'] ?? null,
                'variant_total' => $pricing['variant_total'],
                'addon_total' => $pricing['addon_total'],
                'final_price' => $pricing['unit_price']
            ]);

            // Attach variants
            if (!empty($itemData['variant_ids'])) {
                foreach ($itemData['variant_ids'] as $variantId) {
                    $variant = \App\Models\Variant::find($variantId);
                    if ($variant) {
                        $orderItem->variantItems()->attach($variantId, [
                            'variant_price' => $variant->price
                        ]);
                    }
                }
            }

            // Attach addons
            if (!empty($itemData['addon_ids'])) {
                foreach ($itemData['addon_ids'] as $addonId) {
                    $addon = \App\Models\Addon::find($addonId);
                    if ($addon) {
                        $orderItem->addonItems()->attach($addonId, [
                            'price' => $addon->price
                        ]);
                    }
                }
            }

            // Update order total
            $order->updateTotalPrice();

            return $orderItem->load(['menu', 'variantItems', 'addonItems']);
        });
    }

    public function updateOrderItem(Order $order, OrderItem $orderItem, array $itemData): OrderItem
    {
        return DB::transaction(function () use ($order, $orderItem, $itemData) {
            // Validate that the item belongs to the order
            if ($orderItem->order_id !== $order->id) {
                throw new \InvalidArgumentException('Item tidak termasuk dalam order ini');
            }

            $menu = \App\Models\Menu::findOrFail($itemData['menu_id'] ?? $orderItem->menu_id);
            
            // Calculate new pricing
            $pricing = $this->cartService->pricingService->calculatePrice(
                $menu,
                $itemData['variant_ids'] ?? [],
                $itemData['addon_ids'] ?? [],
                $itemData['quantity'] ?? $orderItem->quantity
            );

            // Update order item
            $orderItem->update([
                'quantity' => $itemData['quantity'] ?? $orderItem->quantity,
                'notes' => $itemData['notes'] ?? $orderItem->notes,
                'variant_total' => $pricing['variant_total'],
                'addon_total' => $pricing['addon_total'],
                'final_price' => $pricing['unit_price']
            ]);

            // Sync variants
            if (isset($itemData['variant_ids'])) {
                $orderItem->variantItems()->detach();
                foreach ($itemData['variant_ids'] as $variantId) {
                    $variant = \App\Models\Variant::find($variantId);
                    if ($variant) {
                        $orderItem->variantItems()->attach($variantId, [
                            'variant_price' => $variant->price
                        ]);
                    }
                }
            }

            // Sync addons
            if (isset($itemData['addon_ids'])) {
                $orderItem->addonItems()->detach();
                foreach ($itemData['addon_ids'] as $addonId) {
                    $addon = \App\Models\Addon::find($addonId);
                    if ($addon) {
                        $orderItem->addonItems()->attach($addonId, [
                            'price' => $addon->price
                        ]);
                    }
                }
            }

            // Update order total
            $order->updateTotalPrice();

            return $orderItem->fresh(['menu', 'variantItems', 'addonItems']);
        });
    }

    public function removeOrderItem(Order $order, OrderItem $orderItem): bool
    {
        return DB::transaction(function () use ($order, $orderItem) {
            // Validate that the item belongs to the order
            if ($orderItem->order_id !== $order->id) {
                throw new \InvalidArgumentException('Item tidak termasuk dalam order ini');
            }

            // Delete related variant and addon records
            $orderItem->variantItems()->detach();
            $orderItem->addonItems()->detach();

            // Delete the order item
            $orderItem->delete();

            // Update order total
            $order->updateTotalPrice();

            return true;
        });
    }

    public function getOrderSummary(Order $order): array
    {
        $items = $order->getOrderItemsWithDetails();
        
        $summary = [
            'order' => $order,
            'items' => [],
            'subtotal' => 0,
            'variant_total' => 0,
            'addon_total' => 0,
            'total' => $order->total_price
        ];

        foreach ($items as $item) {
            $itemSummary = [
                'id' => $item->id,
                'menu_name' => $item->menu->name,
                'quantity' => $item->quantity,
                'unit_price' => $item->price,
                'variant_total' => $item->variant_total,
                'addon_total' => $item->addon_total,
                'final_price' => $item->final_price,
                'notes' => $item->notes,
                'variants' => $item->variantItems->map(function ($variant) {
                    return [
                        'name' => $variant->name,
                        'price' => $variant->price
                    ];
                }),
                'addons' => $item->addonItems->map(function ($addon) {
                    return [
                        'name' => $addon->name,
                        'price' => $addon->price
                    ];
                })
            ];

            $summary['items'][] = $itemSummary;
            $summary['subtotal'] += $item->getSubtotal();
            $summary['variant_total'] += $item->getVariantTotal();
            $summary['addon_total'] += $item->getAddonTotal();
        }

        return $summary;
    }
}
