<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\VariantGroup;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;

class VariantSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('variants')->delete();
        DB::table('variant_groups')->delete();

        // Get sample menus
        $nasiGoreng = Menu::where('name', 'like', '%Nasi Goreng%')->first();
        $mieAyam = Menu::where('name', 'like', '%Mie Ayam%')->first();
        $bakso = Menu::where('name', 'like', '%Bakso%')->first();

        if ($nasiGoreng) {
            // Create variant group for Nasi Goreng
            $variantGroup = VariantGroup::create([
                'menu_id' => $nasiGoreng->id,
                'name' => 'Pilih Varian',
                'type' => 'single',
                'is_required' => true,
                'min_selection' => 1,
                'max_selection' => 1
            ]);

            // Add variants
            Variant::insert([
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Original',
                    'price' => 0,
                    'stock' => 50,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Telur',
                    'price' => 3000,
                    'stock' => 30,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Sosis',
                    'price' => 4000,
                    'stock' => 25,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Spesial',
                    'price' => 7000,
                    'stock' => 20,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Create addon group for Nasi Goreng
            $addonGroup = \App\Models\AddonGroup::create([
                'menu_id' => $nasiGoreng->id,
                'name' => 'Tambahan',
                'type' => 'multiple',
                'is_required' => false,
                'min_selection' => 0,
                'max_selection' => 3
            ]);

            // Add addons
            \App\Models\Addon::insert([
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Telur Mata Sapi',
                    'price' => 3000,
                    'stock' => 30,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Keju Parut',
                    'price' => 2000,
                    'stock' => 25,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Bakso Urat',
                    'price' => 5000,
                    'stock' => 20,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Ayam Suwir',
                    'price' => 4000,
                    'stock' => 15,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }

        if ($mieAyam) {
            // Create variant group for Mie Ayam
            $variantGroup = VariantGroup::create([
                'menu_id' => $mieAyam->id,
                'name' => 'Pilih Level',
                'type' => 'single',
                'is_required' => true,
                'min_selection' => 1,
                'max_selection' => 1
            ]);

            // Add variants
            Variant::insert([
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Biasa',
                    'price' => 0,
                    'stock' => 40,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Pedas',
                    'price' => 1000,
                    'stock' => 30,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Extra Pedas',
                    'price' => 2000,
                    'stock' => 20,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Create addon group for Mie Ayam
            $addonGroup = \App\Models\AddonGroup::create([
                'menu_id' => $mieAyam->id,
                'name' => 'Toping Tambahan',
                'type' => 'multiple',
                'is_required' => false,
                'min_selection' => 0,
                'max_selection' => 5
            ]);

            // Add addons
            \App\Models\Addon::insert([
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Pangsit Goreng',
                    'price' => 2000,
                    'stock' => 25,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Bakso',
                    'price' => 3000,
                    'stock' => 30,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Ceker',
                    'price' => 2500,
                    'stock' => 20,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }

        if ($bakso) {
            // Create variant group for Bakso
            $variantGroup = VariantGroup::create([
                'menu_id' => $bakso->id,
                'name' => 'Pilih Ukuran',
                'type' => 'single',
                'is_required' => true,
                'min_selection' => 1,
                'max_selection' => 1
            ]);

            // Add variants
            Variant::insert([
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Kecil (3 Bakso)',
                    'price' => 0,
                    'stock' => 30,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Sedang (5 Bakso)',
                    'price' => 3000,
                    'stock' => 25,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'variant_group_id' => $variantGroup->id,
                    'name' => 'Besar (7 Bakso)',
                    'price' => 6000,
                    'stock' => 20,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);

            // Create addon group for Bakso
            $addonGroup = \App\Models\AddonGroup::create([
                'menu_id' => $bakso->id,
                'name' => 'Extra',
                'type' => 'multiple',
                'is_required' => false,
                'min_selection' => 0,
                'max_selection' => null
            ]);

            // Add addons
            \App\Models\Addon::insert([
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Mie',
                    'price' => 2000,
                    'stock' => 30,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Nasi',
                    'price' => 3000,
                    'stock' => 25,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'addon_group_id' => $addonGroup->id,
                    'name' => 'Telur',
                    'price' => 3000,
                    'stock' => 20,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }
}
