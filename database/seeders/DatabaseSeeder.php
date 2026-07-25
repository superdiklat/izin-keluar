<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat role
        $this->call(RoleSeeder::class);

        // Membuat akun admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@izinkeluar.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('12345678'),
            ]
        );

        // Memberikan role Admin
        $admin->assignRole('Admin');
    }
}