<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\VariantGroup;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class VariantController extends Controller
{
    public function index(Menu $menu): JsonResponse
    {
        $variantGroups = $menu->variantGroups()
            ->with('availableVariants')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $variantGroups
        ]);
    }

    public function store(Request $request, Menu $menu): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => ['required', Rule::in(['single', 'multiple'])],
            'is_required' => 'boolean',
            'min_selection' => 'integer|min:0',
            'max_selection' => 'integer|min:1|nullable',
            'variants' => 'required|array|min:1',
            'variants.*.name' => 'required|string|max:255',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'integer|min:0',
            'variants.*.is_available' => 'boolean'
        ]);

        $variantGroup = $menu->variantGroups()->create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'is_required' => $validated['is_required'] ?? true,
            'min_selection' => $validated['min_selection'] ?? 1,
            'max_selection' => $validated['max_selection']
        ]);

        foreach ($validated['variants'] as $variantData) {
            $variantGroup->variants()->create([
                'name' => $variantData['name'],
                'price' => $variantData['price'],
                'stock' => $variantData['stock'] ?? 0,
                'is_available' => $variantData['is_available'] ?? true
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Variant group created successfully',
            'data' => $variantGroup->load('variants')
        ]);
    }

    public function update(Request $request, Menu $menu, VariantGroup $variantGroup): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => ['sometimes', Rule::in(['single', 'multiple'])],
            'is_required' => 'sometimes|boolean',
            'min_selection' => 'sometimes|integer|min:0',
            'max_selection' => 'sometimes|integer|min:1|nullable'
        ]);

        $variantGroup->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Variant group updated successfully',
            'data' => $variantGroup->load('variants')
        ]);
    }

    public function destroy(Menu $menu, VariantGroup $variantGroup): JsonResponse
    {
        $variantGroup->delete();

        return response()->json([
            'success' => true,
            'message' => 'Variant group deleted successfully'
        ]);
    }

    public function updateVariant(Request $request, Menu $menu, VariantGroup $variantGroup, Variant $variant): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'is_available' => 'sometimes|boolean'
        ]);

        $variant->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Variant updated successfully',
            'data' => $variant
        ]);
    }

    public function destroyVariant(Menu $menu, VariantGroup $variantGroup, Variant $variant): JsonResponse
    {
        $variant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Variant deleted successfully'
        ]);
    }
}
