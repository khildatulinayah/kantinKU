<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\AddonGroup;
use App\Models\Addon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class AddonController extends Controller
{
    public function index(Menu $menu): JsonResponse
    {
        $addonGroups = $menu->addonGroups()
            ->with('availableAddons')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $addonGroups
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
            'addons' => 'required|array|min:1',
            'addons.*.name' => 'required|string|max:255',
            'addons.*.price' => 'required|numeric|min:0',
            'addons.*.stock' => 'integer|min:0',
            'addons.*.is_available' => 'boolean'
        ]);

        $addonGroup = $menu->addonGroups()->create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'is_required' => $validated['is_required'] ?? false,
            'min_selection' => $validated['min_selection'] ?? 0,
            'max_selection' => $validated['max_selection']
        ]);

        foreach ($validated['addons'] as $addonData) {
            $addonGroup->addons()->create([
                'name' => $addonData['name'],
                'price' => $addonData['price'],
                'stock' => $addonData['stock'] ?? 0,
                'is_available' => $addonData['is_available'] ?? true
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Addon group created successfully',
            'data' => $addonGroup->load('addons')
        ]);
    }

    public function update(Request $request, Menu $menu, AddonGroup $addonGroup): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => ['sometimes', Rule::in(['single', 'multiple'])],
            'is_required' => 'sometimes|boolean',
            'min_selection' => 'sometimes|integer|min:0',
            'max_selection' => 'sometimes|integer|min:1|nullable'
        ]);

        $addonGroup->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Addon group updated successfully',
            'data' => $addonGroup->load('addons')
        ]);
    }

    public function destroy(Menu $menu, AddonGroup $addonGroup): JsonResponse
    {
        $addonGroup->delete();

        return response()->json([
            'success' => true,
            'message' => 'Addon group deleted successfully'
        ]);
    }

    public function updateAddon(Request $request, Menu $menu, AddonGroup $addonGroup, Addon $addon): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'is_available' => 'sometimes|boolean'
        ]);

        $addon->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Addon updated successfully',
            'data' => $addon
        ]);
    }

    public function destroyAddon(Menu $menu, AddonGroup $addonGroup, Addon $addon): JsonResponse
    {
        $addon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Addon deleted successfully'
        ]);
    }
}
