<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CellarioSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account
        $admin = User::create([
            'firstName' => 'Admin',
            'lastName' => 'Cellario',
            'email' => 'admin@cellario.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Sample Products
        $products = [
            [
                'adminID' => $admin->id,
                'brand' => 'Apple',
                'model_name' => 'iPhone 15 Pro Max',
                'category' => 'smartphone',
                'description' => 'The ultimate iPhone with titanium design, A17 Pro chip, and an advanced camera system with 5x optical zoom.',
                'price' => 1199.00,
                'stock' => 15,
                'status' => 'active',
                'image' => '/uploads/iphone.png'
            ],
            [
                'adminID' => $admin->id,
                'brand' => 'Samsung',
                'model_name' => 'Galaxy Z Fold 5',
                'category' => 'smartphone',
                'description' => 'Experience the future with the Galaxy Z Fold 5. A stunning foldable display, Snapdragon 8 Gen 2 processor.',
                'price' => 1799.00,
                'stock' => 8,
                'status' => 'active',
                'image' => '/uploads/fold.png'
            ],
            [
                'adminID' => $admin->id,
                'brand' => 'Apple',
                'model_name' => 'MacBook Pro 16-inch M3 Max',
                'category' => 'laptop',
                'description' => 'Supercharged by M3 Max, the MacBook Pro 16-inch delivers unprecedented performance.',
                'price' => 3499.00,
                'stock' => 10,
                'status' => 'active',
                'image' => '/uploads/macbook.png'
            ],
            [
                'adminID' => $admin->id,
                'brand' => 'Sony',
                'model_name' => 'WH-1000XM5',
                'category' => 'audio',
                'description' => 'Industry-leading noise cancellation with two processors and eight microphones.',
                'price' => 399.00,
                'stock' => 25,
                'status' => 'active',
                'image' => '/uploads/sony.png'
            ],
            [
                'adminID' => $admin->id,
                'brand' => 'Bose',
                'model_name' => 'QuietComfort Ultra Headphones',
                'category' => 'audio',
                'description' => 'Bose QuietComfort Ultra Headphones feature world-class noise cancellation.',
                'price' => 429.00,
                'stock' => 18,
                'status' => 'active',
                'image' => '/uploads/bose.png'
            ],
            [
                'adminID' => $admin->id,
                'brand' => 'Bang & Olufsen',
                'model_name' => 'Beoplay H95',
                'category' => 'audio',
                'description' => 'Premium wireless headphones with best-in-class active noise cancellation.',
                'price' => 799.00,
                'stock' => 5,
                'status' => 'active',
                'image' => '/uploads/bo.png'
            ],
            [
                'adminID' => $admin->id,
                'brand' => 'Apple',
                'model_name' => 'Apple Watch Ultra 2',
                'category' => 'accessory',
                'description' => 'The most rugged and capable Apple Watch ever. Titanium case, precision dual-frequency GPS.',
                'price' => 799.00,
                'stock' => 12,
                'status' => 'active',
                'image' => '/uploads/watch.png'
            ],
            [
                'adminID' => $admin->id,
                'brand' => 'Samsung',
                'model_name' => 'Galaxy Tab S9 Ultra',
                'category' => 'laptop',
                'description' => 'The Galaxy Tab S9 Ultra features a massive 14.6-inch Dynamic AMOLED 2X display.',
                'price' => 1199.00,
                'stock' => 7,
                'status' => 'active',
                'image' => '/uploads/tab.png'
            ],
        ];

        foreach ($products as $p) {
            $imagePath = $p['image'];
            unset($p['image']);
            $product = Product::create($p);
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'is_main' => true,
            ]);
        }
    }
}
