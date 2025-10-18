<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Palm-Sandal',
            'category' => 'slides',
            'main' => 'retail',
            'price' => 8500,
            'image' => 'products/pamsandal.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'LV-XXX Sneakers',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 35000,
            'image' => 'products/LVXXX.jpg',
            'description' => 'Dust and Wear Sneakers.',
            'stock' => 20,
        ]);
            Product::create([
            'name' => 'Gucci-Black',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 85000,
            'image' => 'products/GUCCI.jpg',
            'description' => 'Nice on Native.',
            'stock' => 15,
        ]);
            Product::create([
            'name' => 'Birkenstock',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/BROWN-BS.jpg',
            'description' => 'Confortable on Native.',
            'stock' => 20,
        ]);
            Product::create([
            'name' => 'Sandal',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 20000,
            'image' => 'products/sandal.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
            Product::create([
            'name' => 'Brown-Shoe',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 85000,
            'image' => 'products/brownshoe.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 20,
        ]);
            Product::create([
            'name' => 'White-Sneakers',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 8500,
            'image' => 'products/whitesneakers.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 35,
        ]);
            Product::create([
            'name' => 'Pointed-Shoe',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 100000,
            'image' => 'products/pointedshoe.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 20,
        ]);
            Product::create([
            'name' => 'Red-Sneakers',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 8500,
            'image' => 'products/redsneakers.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
            Product::create([
            'name' => 'White-Sole',
            'category' => 'Slides/Sneakers',
            'main' => 'retail',
            'price' => 8500,
            'image' => 'products/whitesoul.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
            Product::create([
            'name' => 'Tee Shirt',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men1.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt2',
            'category' => 'Unisex',
            'main' =>'retail',
            'price' => 8000,
            'image' => 'products/men2.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt3',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men3.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt4',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men4.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt5',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men5.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt6',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men6.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt7',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men7.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt8',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men8.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt9',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men9.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Tee Shirt10',
            'category' => 'Unisex',
            'main' => 'retail',
            'price' => 8000,
            'image' => 'products/men10.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
              Product::create([
            'name' => 'Women-wear1',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women1.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear2',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women2.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear3',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women3.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear4',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women4.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear5',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women5.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear6',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women6.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear7',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women7.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear8',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women8.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear9',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women9.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Women-wear10',
            'category' => 'Ladieswear',
            'main' => 'retail',
            'price' => 25000,
            'image' => 'products/women10.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
         Product::create([
            'name' => 'Wrist-watch1',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch2',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch3',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch4',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch5',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch6',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch7',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch8',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch9',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Wrist-watch10',
            'category' => 'Accessories',
            'main' => 'retail',
            'price' => 15000,
            'image' => 'products/acce.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
          Product::create([
            'name' => 'Condom-Boxer1',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer2',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer3',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer4',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer5',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer6',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer7',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer8',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer9',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Condom-Boxer10',
            'category' => 'Boxer/Singlet',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/boxer.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
           Product::create([
            'name' => 'Kiddies-Wears1',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids1.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears2',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids2.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears3',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids3.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears4',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids4.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears5',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids5.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears6',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids1.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears7',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids4.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears8',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids2.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears9',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids5.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);
        Product::create([
            'name' => 'Kiddies-Wears10',
            'category' => 'kidwears',
            'main' => 'retail',
            'price' => 5000,
            'image' => 'products/kids1.jpg',
            'description' => 'Easy to Wear.',
            'stock' => 10,
        ]);

    }
}