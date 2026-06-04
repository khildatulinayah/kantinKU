<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\MenuPricingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    protected MenuPricingService $pricingService;

    public function __construct(MenuPricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function show(Menu $menu): JsonResponse
    {
        $menu->load(['variantGroups.availableVariants', 'addonGroups.availableAddons']);
        
        return response()->json([
            'success' => true,
            'data' => $this->pricingService->getMenuItemDetails($menu)
        ]);
    }

    public function calculatePrice(Request $request, Menu $menu): JsonResponse
    {
        $validated = $request->validate([
            'variants' => 'array',
            'variants.*' => 'exists:variants,id',
            'addons' => 'array',
            'addons.*' => 'exists:addons,id',
            'quantity' => 'integer|min:1'
        ]);

        try {
            $pricing = $this->pricingService->calculatePrice(
                $menu,
                $validated['variants'] ?? [],
                $validated['addons'] ?? [],
                $validated['quantity'] ?? 1
            );

            return response()->json([
                'success' => true,
                'data' => $pricing
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }
}
