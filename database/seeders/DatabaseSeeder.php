<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ================= SUPER ADMIN =================
        User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345678'),
                'role' => 'super_admin',
                'phone' => '081111111111',
            ]
        );

        // ================= ADMIN =================
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        // ================= TEST USER =================
        User::firstOrCreate(
            ['email' => 'rere@gmail.com'],
            [
                'name' => 'rere',
                'password' => Hash::make('12345678'),
                'role' => 'user',
                'phone' => '082222222222',
            ]
        );

        // ================= RANDOM USER =================
        if (User::where('role', 'user')->count() < 5) {
            User::factory(5)->create();
        }

        $this->call([
            CategorySeeder::class,
            ToolSeeder::class,
            LaravoltSeeder::class,
        ]);
    }
}