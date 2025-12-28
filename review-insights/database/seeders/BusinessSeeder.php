<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Seeder;

class BusinessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Negocio de productos electrónicos para Usuario 1
        $user1 = User::where('email', 'juan@electronics.com')->first();
        if ($user1) {
            Business::create([
                'user_id' => $user1->id,
                'name' => 'TechStore Electronics',
                'type' => 'electronics',
                'description' => 'Tienda especializada en productos electrónicos y tecnología',
            ]);
        }

        // Hostel para Usuario 2
        $user2 = User::where('email', 'maria@hostel.com')->first();
        if ($user2) {
            Business::create([
                'user_id' => $user2->id,
                'name' => 'Backpacker Hostel',
                'type' => 'hostel',
                'description' => 'Hostal económico para mochileros y viajeros',
            ]);
        }

        // Delivery de comidas para Usuario 3
        $user3 = User::where('email', 'carlos@delivery.com')->first();
        if ($user3) {
            Business::create([
                'user_id' => $user3->id,
                'name' => 'FastFood Delivery',
                'type' => 'delivery',
                'description' => 'Servicio de delivery de comidas rápidas',
            ]);
        }
    }
}
