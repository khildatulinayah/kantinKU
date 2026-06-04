<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'category_id' => 1,
                'warung_id' => 1, // Warung Nusantara
                'name' => 'Nasi Goreng',
                'description' => 'Nasi goreng spesial dengan telur, ayam, dan sayuran',
                'price' => 15000,
                'stock' => 20,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'warung_id' => 1, // Warung Nusantara
                'name' => 'Mie Ayam',
                'description' => 'Mie ayam dengan pangsit dan sayuran segar',
                'price' => 12000,
                'stock' => 15,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'warung_id' => 1, // Warung Nusantara
                'name' => 'Ayam Bakar',
                'description' => 'Ayam bakar dengan sambal dan lalapan',
                'price' => 18000,
                'stock' => 10,
                'is_available' => true,
            ],
            [
                'category_id' => 2,
                'warung_id' => 2, // Kedai Minuman Segar
                'name' => 'Es Teh Manis',
                'description' => 'Teh manis dingin segar',
                'price' => 3000,
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'category_id' => 2,
                'warung_id' => 2, // Kedai Minuman Segar
                'name' => 'Jus Jeruk',
                'description' => 'Jus jeruk segar tanpa gula',
                'price' => 8000,
                'stock' => 20,
                'is_available' => true,
            ],
            [
                'category_id' => 3,
                'warung_id' => 1, // Warung Nusantara
                'name' => 'Kentang Goreng',
                'description' => 'Kentang goreng renyah dengan saus',
                'price' => 10000,
                'stock' => 25,
                'is_available' => true,
            ],
            [
                'category_id' => 4,
                'warung_id' => 1, // Warung Nusantara
                'name' => 'Bakso',
                'description' => 'Bakso urat dengan mie',
                'price' => 13000,
                'stock' => 18,
                'is_available' => true,
            ],
            [
                'category_id' => 5,
                'warung_id' => 1, // Warung Nusantara
                'name' => 'Pisang Goreng',
                'description' => 'Pisang goreng madu',
                'price' => 8000,
                'stock' => 30,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            \App\Models\Menu::create($menu);
        }
    }
}
