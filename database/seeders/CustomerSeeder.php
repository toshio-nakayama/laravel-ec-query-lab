<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * 会員・住所・お気に入り・カートを作る。
     */
    public function run(): void
    {
        $now = now();

        // 固定の確認用会員。
        $fixedUsers = [
            [
                'name' => 'EC 管理確認ユーザー',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'member_code' => 'C900001',
                'phone' => '090-0000-0001',
                'status' => 'active',
                'points_balance' => 3000,
                'total_spent_cache' => 0,
                'last_order_at' => null,
                'email_verified_at' => $now,
            ],
            [
                'name' => '山田 太郎',
                'email' => 'buyer1@example.com',
                'password' => Hash::make('password'),
                'member_code' => 'C900002',
                'phone' => '090-0000-0002',
                'status' => 'active',
                'points_balance' => 1500,
                'total_spent_cache' => 0,
                'last_order_at' => null,
                'email_verified_at' => $now,
            ],
            [
                'name' => '佐藤 花子',
                'email' => 'buyer2@example.com',
                'password' => Hash::make('password'),
                'member_code' => 'C900003',
                'phone' => '090-0000-0003',
                'status' => 'active',
                'points_balance' => 2500,
                'total_spent_cache' => 0,
                'last_order_at' => null,
                'email_verified_at' => $now,
            ],
        ];

        foreach ($fixedUsers as $fixedUser) {
            User::query()->updateOrCreate(
                ['email' => $fixedUser['email']],
                $fixedUser
            );
        }

        // 全体で 80 会員くらいになるまで追加。
        $currentCount = User::query()->count();

        if ($currentCount < 80) {
            User::factory()->count(80 - $currentCount)->create();
        }

        $users = User::query()->get();

        // 各会員に 1〜3 件の住所を付ける。
        foreach ($users as $user) {
            $existingAddressCount = UserAddress::query()->where('user_id', $user->id)->count();

            if ($existingAddressCount > 0) {
                continue;
            }

            $addressCount = fake()->numberBetween(1, 3);

            for ($i = 1; $i <= $addressCount; $i++) {
                UserAddress::factory()->create([
                    'user_id' => $user->id,
                    'address_type' => $i === 1 ? 'shipping' : fake()->randomElement(['shipping', 'billing', 'other']),
                    'is_default' => $i === 1,
                    'recipient_name' => $user->name,
                ]);
            }
        }

        $productIds = Product::query()->where('is_published', true)->pluck('id');

        // お気に入りを作る。
        $wishlistRows = [];

        foreach ($users as $user) {
            if ($productIds->isEmpty()) {
                break;
            }

            $pickCount = fake()->numberBetween(0, min(6, $productIds->count()));

            if ($pickCount === 0) {
                continue;
            }

            foreach ($productIds->shuffle()->take($pickCount) as $productId) {
                $wishlistRows[] = [
                    'user_id' => $user->id,
                    'product_id' => $productId,
                    'created_at' => now()->subDays(fake()->numberBetween(0, 60)),
                    'updated_at' => now(),
                ];
            }
        }

        if ($wishlistRows !== []) {
            DB::table('wishlists')->upsert(
                $wishlistRows,
                ['user_id', 'product_id'],
                ['updated_at']
            );
        }

        $variants = ProductVariant::query()
            ->where('status', 'active')
            ->get(['id', 'product_id', 'price', 'sale_price']);

        if ($variants->isEmpty()) {
            return;
        }

        // 現在カートも作っておく。
        foreach ($users->shuffle()->take(min(50, $users->count())) as $user) {
            $cart = Cart::factory()->create([
                'user_id' => $user->id,
                'guest_token' => null,
                'status' => fake()->randomElement(['active', 'active', 'abandoned']),
                'created_at' => now()->subDays(fake()->numberBetween(0, 15)),
                'updated_at' => now(),
            ]);

            $pickCount = fake()->numberBetween(1, min(4, $variants->count()));
            $selectedVariants = $variants->shuffle()->take($pickCount);

            $itemRows = [];

            foreach ($selectedVariants as $variant) {
                $itemRows[] = [
                    'cart_id' => $cart->id,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'quantity' => fake()->numberBetween(1, 3),
                    'unit_price' => $variant->sale_price ?? $variant->price,
                    'selected' => fake()->boolean(85),
                    'added_at' => now()->subDays(fake()->numberBetween(0, 15)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('cart_items')->insert($itemRows);
        }
    }
}
