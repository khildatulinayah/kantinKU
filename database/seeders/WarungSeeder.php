<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WarungSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warungs = [
            [
                'user_id' => 2, // Penjual Kantin
                'name' => 'Warung Nusantara',
                'slug' => 'warung-nusantara',
                'description' => 'Menyediakan makanan khas Indonesia yang lezat dan bergizi',
                'is_active' => true,
            ],
            [
                'user_id' => 2, // Same penjual for now
                'name' => 'Kedai Minuman Segar',
                'slug' => 'kedai-minuman-segar',
                'description' => 'Berbagai minuman segar dan jus buah-buahan',
                'is_active' => true,
            ],
        ];

        foreach ($warungs as $warung) {
            \App\Models\Warung::create($warung);
        }
    }
}
