<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $user = User::first(); // Use first user for simplicity

        Order::create([
            'user_id' => $user->id,
            'date' => now(),
            'total' => 42000,
            'status' => 'Shipped',
            'address' => '12 Elegushi Street, Lekki Phase 1, Lagos'
        ]);

        Order::create([
            'user_id' => $user->id,
            'date' => now()->subDays(5),
            'total' => 18500,
            'status' => 'Pending',
            'address' => '22 Allen Avenue, Ikeja, Lagos'
        ]);
    }
}
