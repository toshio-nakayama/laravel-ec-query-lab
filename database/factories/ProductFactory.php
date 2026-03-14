<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * 商品ヘッダを生成する。
     */
    public function definition(): array
    {
        $prefixes = ['Smart', 'Pro', 'Air', 'Classic', 'Urban', 'Eco', 'Daily', 'Studio'];
        $subjects = ['Headphone', 'Desk', 'Bottle', 'Shirt', 'Keyboard', 'Bag', 'Monitor', 'Coffee'];
        $name = fake()->randomElement($prefixes) . ' ' . fake()->randomElement($subjects) . ' ' . fake()->numerify('##');

        $status = fake()->randomElement(['active', 'active', 'active', 'draft']);
        $isPublished = $status === 'active';

        return [
            'brand_id' => Brand::query()->inRandomOrder()->value('id'),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numerify('###'),
            'product_no' => 'P' . fake()->unique()->numerify('######'),
            'status' => $status,
            'product_type' => 'physical',
            'is_published' => $isPublished,
            'published_at' => $isPublished ? fake()->dateTimeBetween('-180 days', 'now') : null,
            'tax_class' => 'standard',
            'tax_rate' => 10.00,
            'currency' => 'JPY',
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraphs(3, true),
            'attributes_json' => [
                'material' => fake()->randomElement(['cotton', 'oak', 'steel', 'aluminum', 'plastic']),
                'target' => fake()->randomElement(['men', 'women', 'unisex', 'family']),
                'season' => fake()->randomElement(['all', 'spring', 'summer', 'autumn', 'winter']),
            ],
            'sort_order' => fake()->numberBetween(1, 999),
            'review_count_cache' => 0,
            'review_avg_cache' => 0,
            'favorite_count_cache' => 0,
        ];
    }
}
