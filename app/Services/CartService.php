<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Variant;
use App\Models\Addon;
use App\Models\OrderItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CartService
{
    protected MenuPricingService $pricingService;

    public function __construct(MenuPricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function addToCart(Menu $menu, array $variantIds = [], array $addonIds = [], int $quantity = 1, ?string $notes = null): array
    {
        // Calculate pricing
        $pricing = $this->pricingService->calculatePrice($menu, $variantIds, $addonIds, $quantity);
        
        // Generate unique item key
        $itemKey = $this->generateItemKey($menu->id, $variantIds, $addonIds, $notes);
        
        // Get current cart
        $cart = $this->getCart();
        
        // Check if item already exists in cart
        if (isset($cart['items'][$itemKey])) {
            // Update quantity
            $cart['items'][$itemKey]['quantity'] += $quantity;
            $cart['items'][$itemKey]['total_price'] = $pricing['total_price'];
        } else {
            // Add new item
            $cart['items'][$itemKey] = [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'menu_image' => $menu->image,
                'menu_price' => $pricing['base_price'],
                'variant_ids' => $variantIds,
                'addon_ids' => $addonIds,
                'variant_total' => $pricing['variant_total'],
                'addon_total' => $pricing['addon_total'],
                'unit_price' => $pricing['unit_price'],
                'quantity' => $quantity,
                'notes' => $notes,
                'total_price' => $pricing['total_price'],
                'created_at' => now()->toISOString()
            ];
        }
        
        // Update cart totals
        $cart = $this->updateCartTotals($cart);
        
        // Save cart
        $this->saveCart($cart);
        
        return [
            'success' => true,
            'message' => 'Item berhasil ditambahkan ke keranjang',
            'cart' => $cart,
            'item_key' => $itemKey
        ];
    }

    public function removeFromCart(string $itemKey): array
    {
        $cart = $this->getCart();
        
        if (isset($cart['items'][$itemKey])) {
            unset($cart['items'][$itemKey]);
            $cart = $this->updateCartTotals($cart);
            $this->saveCart($cart);
            
            return [
                'success' => true,
                'message' => 'Item berhasil dihapus dari keranjang',
                'cart' => $cart
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Item tidak ditemukan di keranjang'
        ];
    }

    public function updateQuantity(string $itemKey, int $quantity): array
    {
        $cart = $this->getCart();
        
        if (isset($cart['items'][$itemKey])) {
            if ($quantity <= 0) {
                return $this->removeFromCart($itemKey);
            }
            
            $item = $cart['items'][$itemKey];
            $menu = Menu::find($item['menu_id']);
            
            // Recalculate pricing
            $pricing = $this->pricingService->calculatePrice(
                $menu,
                $item['variant_ids'],
                $item['addon_ids'],
                $quantity
            );
            
            $item['quantity'] = $quantity;
            $item['total_price'] = $pricing['total_price'];
            
            $cart['items'][$itemKey] = $item;
            $cart = $this->updateCartTotals($cart);
            $this->saveCart($cart);
            
            return [
                'success' => true,
                'message' => 'Jumlah berhasil diperbarui',
                'cart' => $cart
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Item tidak ditemukan di keranjang'
        ];
    }

    public function getCart(): array
    {
        if (Auth::check()) {
            // For logged in users, you might want to use database cart
            // For now, use session
            return Session::get('cart', ['items' => [], 'total' => 0, 'quantity' => 0]);
        }
        
        return Session::get('cart', ['items' => [], 'total' => 0, 'quantity' => 0]);
    }

    public function clearCart(): array
    {
        Session::forget('cart');
        
        return [
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan',
            'cart' => ['items' => [], 'total' => 0, 'quantity' => 0]
        ];
    }

    public function getCartCount(): int
    {
        $cart = $this->getCart();
        return $cart['quantity'] ?? 0;
    }

    public function getCartTotal(): float
    {
        $cart = $this->getCart();
        return $cart['total'] ?? 0;
    }

    public function getFormattedCartTotal(): string
    {
        return 'Rp' . number_format($this->getCartTotal(), 0, ',', '.');
    }

    protected function generateItemKey(int $menuId, array $variantIds, array $addonIds, ?string $notes): string
    {
        sort($variantIds);
        sort($addonIds);
        
        return md5($menuId . implode(',', $variantIds) . implode(',', $addonIds) . ($notes ?? ''));
    }

    protected function updateCartTotals(array $cart): array
    {
        $total = 0;
        $quantity = 0;
        
        foreach ($cart['items'] as $item) {
            $total += $item['total_price'];
            $quantity += $item['quantity'];
        }
        
        $cart['total'] = $total;
        $cart['quantity'] = $quantity;
        
        return $cart;
    }

    protected function saveCart(array $cart): void
    {
        Session::put('cart', $cart);
    }

    public function getCartItemsWithDetails(): Collection
    {
        $cart = $this->getCart();
        $items = collect();
        
        foreach ($cart['items'] as $itemKey => $item) {
            $menu = Menu::find($item['menu_id']);
            
            if (!$menu) continue;
            
            $variants = [];
            if (!empty($item['variant_ids'])) {
                $variants = Variant::whereIn('id', $item['variant_ids'])->get();
            }
            
            $addons = [];
            if (!empty($item['addon_ids'])) {
                $addons = Addon::whereIn('id', $item['addon_ids'])->get();
            }
            
            $items->push([
                'key' => $itemKey,
                'menu' => $menu,
                'variants' => $variants,
                'addons' => $addons,
                'quantity' => $item['quantity'],
                'notes' => $item['notes'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
                'formatted_unit_price' => 'Rp' . number_format($item['unit_price'], 0, ',', '.'),
                'formatted_total_price' => 'Rp' . number_format($item['total_price'], 0, ',', '.'),
                'display_name' => $this->getItemDisplayName($menu, $variants)
            ]);
        }
        
        return $items;
    }

    protected function getItemDisplayName(Menu $menu, Collection $variants): string
    {
        $name = $menu->name;
        
        if ($variants->isNotEmpty()) {
            $variantNames = $variants->pluck('name')->implode(', ');
            $name .= " ({$variantNames})";
        }
        
        return $name;
    }

    public function convertCartToOrderItems(int $orderId): array
    {
        $cart = $this->getCart();
        $orderItems = [];
        
        foreach ($cart['items'] as $item) {
            $orderItem = OrderItem::create([
                'order_id' => $orderId,
                'menu_id' => $item['menu_id'],
                'quantity' => $item['quantity'],
                'price' => $item['menu_price'],
                'notes' => $item['notes'],
                'variant_total' => $item['variant_total'],
                'addon_total' => $item['addon_total'],
                'final_price' => $item['unit_price']
            ]);
            
            // Attach variants
            foreach ($item['variant_ids'] as $variantId) {
                $variant = Variant::find($variantId);
                if ($variant) {
                    $orderItem->variantItems()->attach($variantId, [
                        'variant_price' => $variant->price
                    ]);
                }
            }
            
            // Attach addons
            foreach ($item['addon_ids'] as $addonId) {
                $addon = Addon::find($addonId);
                if ($addon) {
                    $orderItem->addonItems()->attach($addonId, [
                        'price' => $addon->price
                    ]);
                }
            }
            
            $orderItems[] = $orderItem;
        }
        
        // Clear cart after successful order creation
        $this->clearCart();
        
        return $orderItems;
    }
}
