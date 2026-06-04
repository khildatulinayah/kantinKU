<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Variant;
use App\Models\Addon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class MenuPricingService
{
    public function calculatePrice(
        Menu $menu,
        array $variantIds = [],
        array $addonIds = [],
        int $quantity = 1
    ): array {
        $basePrice = $menu->getBasePrice();
        $variantTotal = 0;
        $addonTotal = 0;

        // Calculate variant prices
        if (!empty($variantIds)) {
            $variants = Variant::whereIn('id', $variantIds)
                ->with('variantGroup')
                ->get();

            $this->validateVariants($variants, $menu);

            foreach ($variants as $variant) {
                $variantTotal += $variant->price;
            }
        }

        // Calculate addon prices
        if (!empty($addonIds)) {
            $addons = Addon::whereIn('id', $addonIds)
                ->with('addonGroup')
                ->get();

            $this->validateAddons($addons, $menu);

            foreach ($addons as $addon) {
                $addonTotal += $addon->price;
            }
        }

        $unitPrice = $basePrice + $variantTotal + $addonTotal;
        $totalPrice = $unitPrice * $quantity;

        return [
            'base_price' => $basePrice,
            'variant_total' => $variantTotal,
            'addon_total' => $addonTotal,
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'formatted_unit_price' => 'Rp' . number_format($unitPrice, 0, ',', '.'),
            'formatted_total_price' => 'Rp' . number_format($totalPrice, 0, ',', '.')
        ];
    }

    private function validateVariants(Collection $variants, Menu $menu): void
    {
        $variantGroups = $menu->variantGroups()->with('variants')->get();

        foreach ($variantGroups as $group) {
            $groupVariants = $variants->where('variant_group_id', $group->id);
            $selectedCount = $groupVariants->count();

            if ($group->is_required && $selectedCount === 0) {
                throw ValidationException::withMessages([
                    'variants' => "Pilihan untuk {$group->name} wajib dipilih"
                ]);
            }

            if ($group->isSingleChoice() && $selectedCount > 1) {
                throw ValidationException::withMessages([
                    'variants' => "Hanya boleh memilih satu opsi untuk {$group->name}"
                ]);
            }

            if ($group->isMultipleChoice()) {
                if ($selectedCount < $group->min_selection) {
                    throw ValidationException::withMessages([
                        'variants' => "Minimal memilih {$group->min_selection} opsi untuk {$group->name}"
                    ]);
                }

                if ($group->max_selection && $selectedCount > $group->max_selection) {
                    throw ValidationException::withMessages([
                        'variants' => "Maksimal memilih {$group->max_selection} opsi untuk {$group->name}"
                    ]);
                }
            }
        }
    }

    private function validateAddons(Collection $addons, Menu $menu): void
    {
        $addonGroups = $menu->addonGroups()->with('addons')->get();

        foreach ($addonGroups as $group) {
            $groupAddons = $addons->where('addon_group_id', $group->id);
            $selectedCount = $groupAddons->count();

            if ($group->is_required && $selectedCount === 0) {
                throw ValidationException::withMessages([
                    'addons' => "Pilihan untuk {$group->name} wajib dipilih"
                ]);
            }

            if ($group->isSingleChoice() && $selectedCount > 1) {
                throw ValidationException::withMessages([
                    'addons' => "Hanya boleh memilih satu opsi untuk {$group->name}"
                ]);
            }

            if ($group->isMultipleChoice()) {
                if ($selectedCount < $group->min_selection) {
                    throw ValidationException::withMessages([
                        'addons' => "Minimal memilih {$group->min_selection} opsi untuk {$group->name}"
                    ]);
                }

                if ($group->max_selection && $selectedCount > $group->max_selection) {
                    throw ValidationException::withMessages([
                        'addons' => "Maksimal memilih {$group->max_selection} opsi untuk {$group->name}"
                    ]);
                }
            }
        }
    }

    public function getMenuItemDetails(Menu $menu): array
    {
        return [
            'id' => $menu->id,
            'name' => $menu->name,
            'description' => $menu->description,
            'image' => $menu->image,
            'base_price' => $menu->getBasePrice(),
            'formatted_base_price' => $menu->getFormattedPrice(),
            'variant_groups' => $menu->getVariantsWithGroups()->map(function ($group) {
                return [
                    'id' => $group->id,
                    'name' => $group->name,
                    'type' => $group->type,
                    'is_required' => $group->is_required,
                    'min_selection' => $group->min_selection,
                    'max_selection' => $group->max_selection,
                    'variants' => $group->availableVariants->map(function ($variant) {
                        return [
                            'id' => $variant->id,
                            'name' => $variant->name,
                            'price' => $variant->price,
                            'formatted_price' => $variant->getFormattedPrice(),
                            'display_name' => $variant->getDisplayName(),
                            'is_available' => $variant->is_available,
                            'stock' => $variant->stock
                        ];
                    })
                ];
            }),
            'addon_groups' => $menu->getAddonsWithGroups()->map(function ($group) {
                return [
                    'id' => $group->id,
                    'name' => $group->name,
                    'type' => $group->type,
                    'is_required' => $group->is_required,
                    'min_selection' => $group->min_selection,
                    'max_selection' => $group->max_selection,
                    'addons' => $group->availableAddons->map(function ($addon) {
                        return [
                            'id' => $addon->id,
                            'name' => $addon->name,
                            'price' => $addon->price,
                            'formatted_price' => $addon->getFormattedPrice(),
                            'display_name' => $addon->getDisplayName(),
                            'is_available' => $addon->is_available,
                            'stock' => $addon->stock
                        ];
                    })
                ];
            })
        ];
    }
}
