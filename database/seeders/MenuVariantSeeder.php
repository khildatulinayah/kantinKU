<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuVariant;

class MenuVariantSeeder extends Seeder
{
    public function run()
    {
        // Get some menus to add variants
        $sosisBakar = Menu::where('name', 'like', '%sosis%')->first();
        $cireng = Menu::where('name', 'like', '%cireng%')->first();
        $nasiGoreng = Menu::where('name', 'like', '%nasi goreng%')->first();
        $esTeh = Menu::where('name', 'like', '%es teh%')->first();

        // Sosis Bakar - Size Variants
        if ($sosisBakar) {
            MenuVariant::create([
                'menu_id' => $sosisBakar->id,
                'name' => 'Small',
                'type' => 'size',
                'price' => 8000,
                'stock' => 20,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $sosisBakar->id,
                'name' => 'Medium',
                'type' => 'size',
                'price' => 12000,
                'stock' => 15,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $sosisBakar->id,
                'name' => 'Jumbo',
                'type' => 'size',
                'price' => 18000,
                'stock' => 10,
                'is_available' => true
            ]);
        }

        // Cireng Isi - Flavor Variants
        if ($cireng) {
            MenuVariant::create([
                'menu_id' => $cireng->id,
                'name' => 'Ayam Suwir',
                'type' => 'flavor',
                'price' => 0, // Base price
                'stock' => 25,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $cireng->id,
                'name' => 'Keju',
                'type' => 'flavor',
                'price' => 2000,
                'stock' => 20,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $cireng->id,
                'name' => 'Sosis',
                'type' => 'flavor',
                'price' => 3000,
                'stock' => 15,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $cireng->id,
                'name' => 'Coklat',
                'type' => 'flavor',
                'price' => 1500,
                'stock' => 18,
                'is_available' => true
            ]);
        }

        // Nasi Goreng - Topping Variants
        if ($nasiGoreng) {
            MenuVariant::create([
                'menu_id' => $nasiGoreng->id,
                'name' => 'Telur Mata Sapi',
                'type' => 'topping',
                'price' => 5000,
                'stock' => 30,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $nasiGoreng->id,
                'name' => 'Ayam Suwir',
                'type' => 'topping',
                'price' => 8000,
                'stock' => 20,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $nasiGoreng->id,
                'name' => 'Udang',
                'type' => 'topping',
                'price' => 10000,
                'stock' => 15,
                'is_available' => true
            ]);
        }

        // Es Teh - Size Variants
        if ($esTeh) {
            MenuVariant::create([
                'menu_id' => $esTeh->id,
                'name' => 'Regular',
                'type' => 'size',
                'price' => 0, // Base price
                'stock' => 50,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $esTeh->id,
                'name' => 'Large',
                'type' => 'size',
                'price' => 3000,
                'stock' => 40,
                'is_available' => true
            ]);

            MenuVariant::create([
                'menu_id' => $esTeh->id,
                'name' => 'Jumbo',
                'type' => 'size',
                'price' => 6000,
                'stock' => 30,
                'is_available' => true
            ]);
        }
    }
}
