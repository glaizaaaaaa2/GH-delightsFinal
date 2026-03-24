<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────
        $admin = User::create([
            'name'              => 'GH Admin',
            'email'             => 'admin@ghdelights.com',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // ── Categories ─────────────────────────────────────────────
        $categories = collect([
            ['name' => 'Pastries',     'slug' => 'pastries',    'type' => 'product'],
            ['name' => 'Cakes',        'slug' => 'cakes',       'type' => 'product'],
            ['name' => 'Cookies',      'slug' => 'cookies',     'type' => 'product'],
            ['name' => 'Breads',       'slug' => 'breads',      'type' => 'product'],
            ['name' => 'Custom Order', 'slug' => 'custom-order','type' => 'service'],
            ['name' => 'Catering',     'slug' => 'catering',    'type' => 'service'],
        ])->map(fn ($c) => Category::create($c));

        // ── Products ───────────────────────────────────────────────
        $products = [
            ['name' => 'Butter Croissant',       'price' => 65,   'stock' => 50, 'category' => 'Pastries',  'is_featured' => true,  'brand' => 'GH Classic'],
            ['name' => 'Strawberry Layer Cake',  'price' => 890,  'stock' => 10, 'category' => 'Cakes',     'is_featured' => true,  'brand' => 'GH Premium'],
            ['name' => 'Rose Cupcakes (6pcs)',    'price' => 320,  'stock' => 30, 'category' => 'Pastries',  'is_featured' => false, 'brand' => 'GH Classic'],
            ['name' => 'Glazed Donuts (dozen)',   'price' => 380,  'stock' => 20, 'category' => 'Pastries',  'is_featured' => false, 'brand' => 'GH Classic'],
            ['name' => 'Sourdough Loaf',          'price' => 180,  'stock' => 15, 'category' => 'Breads',    'is_featured' => false, 'brand' => 'GH Artisan'],
            ['name' => 'Chocolate Fudge Brownies','price' => 220,  'stock' => 25, 'category' => 'Cookies',   'is_featured' => false, 'brand' => 'GH Classic'],
            ['name' => 'Birthday Cake (Custom)',  'price' => 1500, 'stock' => 5,  'category' => 'Custom Order','is_featured'=> true,  'brand' => 'GH Premium', 'type' => 'service'],
            ['name' => 'Ube Cheese Pandesal',     'price' => 35,   'stock' => 60, 'category' => 'Breads',    'is_featured' => false, 'brand' => 'GH Classic'],
            ['name' => 'Matcha Swiss Roll',       'price' => 420,  'stock' => 12, 'category' => 'Cakes',     'is_featured' => false, 'brand' => 'GH Premium'],
            ['name' => 'Assorted Cookie Box',     'price' => 280,  'stock' => 18, 'category' => 'Cookies',   'is_featured' => false, 'brand' => 'GH Classic'],
        ];

        $createdProducts = collect();
        foreach ($products as $p) {
            $cat = $categories->firstWhere('name', $p['category']);
            $createdProducts->push(Product::create([
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']),
                'description' => "Freshly made {$p['name']}. Crafted with the finest ingredients by our pastry artisans.",
                'price'       => $p['price'],
                'stock'       => $p['stock'],
                'category_id' => $cat->id,
                'is_featured' => $p['is_featured'],
                'brand'       => $p['brand'] ?? 'GH Delights',
                'type'        => $p['type'] ?? 'product',
                'status'      => 'active',
            ]));
        }

        // ── Customers ──────────────────────────────────────────────
        $customerData = [
            ['name' => 'Mia Santos',   'email' => 'mia@example.com'],
            ['name' => 'Carlo Reyes',  'email' => 'carlo@example.com'],
            ['name' => 'Trisha Lim',   'email' => 'trisha@example.com'],
            ['name' => 'Juan Dela Cruz','email' => 'juan@example.com'],
            ['name' => 'Ana Garcia',   'email' => 'ana@example.com'],
        ];

        $customers = collect();
        foreach ($customerData as $cd) {
            $customers->push(User::create([
                'name'              => $cd['name'],
                'email'             => $cd['email'],
                'password'          => Hash::make('password'),
                'role'              => 'customer',
                'status'            => 'active',
                'email_verified_at' => now(),
                'address'           => fake()->address(),
                'phone'             => '09' . fake()->numerify('#########'),
            ]));
        }

        // ── Orders ─────────────────────────────────────────────────
        foreach ($customers as $customer) {
            for ($o = 0; $o < rand(2, 4); $o++) {
                $selectedProducts = $createdProducts->random(rand(1, 3));
                $subtotal = 0;

                $order = Order::create([
                    'user_id'          => $customer->id,
                    'subtotal'         => 0, // will update
                    'tax'              => 0,
                    'total'            => 0,
                    'shipping_name'    => $customer->name,
                    'shipping_address' => fake()->address(),
                    'shipping_phone'   => '09' . fake()->numerify('#########'),
                    'payment_method'   => collect(['cod','gcash','bank'])->random(),
                    'payment_status'   => 'paid',
                    'status'           => collect(['delivered','delivered','shipped','processing'])->random(),
                    'created_at'       => now()->subDays(rand(1, 180)),
                ]);

                foreach ($selectedProducts as $product) {
                    $qty  = rand(1, 3);
                    $line = $product->price * $qty;
                    $subtotal += $line;
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $qty,
                        'unit_price' => $product->price,
                        'subtotal'   => $line,
                    ]);
                }

                $tax = $subtotal * 0.12;
                $order->update(['subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax]);

                // Reviews for delivered orders
                if ($order->status === 'delivered') {
                    foreach ($selectedProducts as $product) {
                        if (!$customer->hasReviewed($product->id, $order->id)) {
                            Review::create([
                                'user_id'    => $customer->id,
                                'product_id' => $product->id,
                                'order_id'   => $order->id,
                                'rating'     => rand(3, 5),
                                'title'      => collect(['Absolutely delicious!', 'Will order again!', 'Great quality!', 'Loved it!'])->random(),
                                'body'       => collect([
                                    'The pastries were incredibly fresh and perfectly made. Highly recommend!',
                                    'Ordered for my family and everyone loved it. Will definitely order again.',
                                    'Amazing quality for the price. The packaging was also very nice.',
                                    'Best pastry shop in town! The ' . $product->name . ' is exceptional.',
                                ])->random(),
                                'status'     => 'published',
                            ]);
                        }
                    }
                }
            }
        }
    }
}
