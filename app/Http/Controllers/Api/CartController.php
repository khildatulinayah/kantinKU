<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(): JsonResponse
    {
        $cart = $this->cartService->getCart();
        $cartItems = $this->cartService->getCartItemsWithDetails();

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $cartItems,
                'total' => $cart['total'],
                'quantity' => $cart['quantity'],
                'formatted_total' => $this->cartService->getFormattedCartTotal()
            ]
        ]);
    }

    public function add(Request $request, Menu $menu): JsonResponse
    {
        $validated = $request->validate([
            'variants' => 'array',
            'variants.*' => 'exists:variants,id',
            'addons' => 'array',
            'addons.*' => 'exists:addons,id',
            'quantity' => 'integer|min:1|max:99',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            $result = $this->cartService->addToCart(
                $menu,
                $validated['variants'] ?? [],
                $validated['addons'] ?? [],
                $validated['quantity'] ?? 1,
                $validated['notes'] ?? null
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_key' => 'required|string',
            'quantity' => 'required|integer|min:0|max:99'
        ]);

        $result = $this->cartService->updateQuantity(
            $validated['item_key'],
            $validated['quantity']
        );

        return response()->json($result);
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_key' => 'required|string'
        ]);

        $result = $this->cartService->removeFromCart($validated['item_key']);

        return response()->json($result);
    }

    public function clear(): JsonResponse
    {
        $result = $this->cartService->clearCart();

        return response()->json($result);
    }

    public function count(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'count' => $this->cartService->getCartCount(),
                'total' => $this->cartService->getCartTotal(),
                'formatted_total' => $this->cartService->getFormattedCartTotal()
            ]
        ]);
    }
}
