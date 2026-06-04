<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Sekolah',
                'email' => 'admin@kantinku.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'Penjual Kantin',
                'email' => 'penjual@kantinku.com',
                'password' => bcrypt('password'),
                'role' => 'penjual',
            ],
            [
                'name' => 'Siswa Test',
                'email' => 'siswa@kantinku.com',
                'password' => bcrypt('password'),
                'role' => 'siswa',
            ],
            [
                'name' => 'Ahmad Rizki',
                'email' => 'ahmad@student.com',
                'password' => bcrypt('password'),
                'role' => 'siswa',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@student.com',
                'password' => bcrypt('password'),
                'role' => 'siswa',
            ],
        ];

        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
