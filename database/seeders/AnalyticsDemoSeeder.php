<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Faker\Factory as Faker;

class AnalyticsDemoSeeder extends Seeder {
  public function run() : void {
    $faker = Faker::create();

    // Users
    $users = [];
    for ($i = 1; $i <= 100; $i++) {
      $name    = $faker->name();
      $email   = Str::slug($name, '.') . "@example.com";
      $users[] = [
        'name'              => $name,
        'email'             => strtolower($email),
        'email_verified_at' => now(),
        'password'          => bcrypt('password'),
        'remember_token'    => Str::random(10),
        'created_at'        => now()->subDays(rand(50, 200)),
        'updated_at'        => now(),
      ];
    }
    DB::table('users')->insert($users);

    // Products
    $categories = [
      'Electronics',
      'Home & Kitchen',
      'Books',
      'Fashion',
      'Beauty & Health',
      'Sports & Outdoors',
      'Toys & Games'
    ];

    $products = [];
    for ($i = 1; $i <= 50; $i++) {
      $category = $categories[array_rand($categories)];
      $name     = match ($category) {
        'Electronics'       => $faker->randomElement(['Bluetooth Speaker', 'Wireless Mouse', 'Smartphone', 'USB-C Charger', 'Headphones']),
        'Home & Kitchen'    => $faker->randomElement(['Coffee Maker', 'Vacuum Cleaner', 'Air Purifier', 'Blender', 'Microwave']),
        'Books'             => $faker->randomElement(['The Laravel Journey', 'Mastering PHP 8', 'Design Patterns in Practice', 'Clean Code', 'Modern APIs']),
        'Fashion'           => $faker->randomElement(['Men’s T-Shirt', 'Women’s Jacket', 'Sneakers', 'Jeans', 'Watch']),
        'Beauty & Health'   => $faker->randomElement(['Face Cream', 'Vitamin C Serum', 'Perfume', 'Hair Dryer', 'Shampoo']),
        'Sports & Outdoors' => $faker->randomElement(['Yoga Mat', 'Running Shoes', 'Camping Tent', 'Dumbbells', 'Backpack']),
        'Toys & Games'      => $faker->randomElement(['Puzzle Set', 'RC Car', 'Lego Kit', 'Action Figure', 'Board Game']),
        default             => 'Product ' . Str::random(5)
      };

      $products[] = [
        'name'       => $name,
        'category'   => $category,
        'price'      => $faker->randomFloat(2, 5, 500),
        'created_at' => now()->subDays(rand(50, 200)),
        'updated_at' => now(),
      ];
    }
    DB::table('products')->insert($products);

    // Orders & Order Items
    $orders     = [];
    $orderItems = [];

    for ($i = 1; $i <= 300; $i++) {
      $userId    = rand(1, 100);
      $createdAt = Carbon::now()->subDays(rand(1, 180));

      $orders[] = [
        'user_id'      => $userId,
        'total_amount' => 0,
        'created_at'   => $createdAt,
        'updated_at'   => $createdAt,
      ];
    }

    DB::table('orders')->insert($orders);

    $orderId = 1;
    foreach ($orders as &$order) {
      $itemCount = rand(1, 5);
      $total     = 0;

      for ($j = 1; $j <= $itemCount; $j++) {
        $productId = rand(1, 50);
        $price     = DB::table('products')->where('id', $productId)->value('price');
        $quantity  = rand(1, 3);
        $total += $price * $quantity;

        $orderItems[] = [
          'order_id'   => $orderId,
          'product_id' => $productId,
          'quantity'   => $quantity,
          'price'      => $price,
          'created_at' => $order['created_at'],
          'updated_at' => $order['updated_at'],
        ];
      }

      DB::table('orders')->where('id', $orderId)->update(['total_amount' => $total]);
      $orderId++;
    }

    DB::table('order_items')->insert($orderItems);
  }
}
