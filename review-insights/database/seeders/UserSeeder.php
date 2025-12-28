<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario 1: Negocio de productos electrónicos
        $user1 = User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@electronics.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Usuario 2: Hostel
        $user2 = User::create([
            'name' => 'María García',
            'email' => 'maria@hostel.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Usuario 3: Delivery de comidas
        $user3 = User::create([
            'name' => 'Carlos López',
            'email' => 'carlos@delivery.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
    }
}
