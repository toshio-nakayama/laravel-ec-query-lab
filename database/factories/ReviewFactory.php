<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * レビューを生成する。
     */
    public function definition(): array
    {
        $productId = Product::query()->inRandomOrder()->value('id');
        $variantId = $productId ? ProductVariant::query()->where('product_id', $productId)->inRandomOrder()->value('id') : null;

        $titles = [
            '満足しています',
            'コスパが良いです',
            '配送も早くて助かりました',
            '想像より使いやすい',
            'リピート候補です',
        ];

        return [
            'user_id' => User::query()->inRandomOrder()->value('id'),
            'product_id' => $productId,
            'product_variant_id' => $variantId,
            'order_item_id' => null,
            'rating' => fake()->randomElement([3, 4, 4, 5, 5]),
            'title' => fake()->randomElement($titles),
            'body' => fake()->paragraph(),
            'status' => 'approved',
            'is_verified_purchase' => true,
            'approved_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }
}
