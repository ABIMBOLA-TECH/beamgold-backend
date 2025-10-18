<?php

namespace Database\Seeders;

use App\Models\Wishlist;
use App\Models\User;
use Illuminate\Database\Seeder;

class WishlistSeeder extends Seeder
{
    public function run()
    {
        $user = User::first();

        Wishlist::create([
            'user_id' => $user->id,
            'name' => "Men's Blazer",
            'price' => 15000
        ]);

        Wishlist::create([
            'user_id' => $user->id,
            'name' => "Leather Shoes",
            'price' => 12000
        ]);
    }
}
