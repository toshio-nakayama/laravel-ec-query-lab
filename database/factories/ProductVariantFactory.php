<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * SKU を生成する。
     */
    public function definition(): array
    {
        $colors = ['Black', 'White', 'Silver', 'Blue', 'Navy', 'Olive'];
        $sizes = ['S', 'M', 'L', 'XL', 'One'];

        $color = fake()->randomElement($colors);
        $size = fake()->randomElement($sizes);

        $price = fake()->numberBetween(2500, 29800);
        $salePrice = fake()->boolean(35) ? max(1000, $price - fake()->numberBetween(300, 3000)) : null;

        return [
            'product_id' => Product::query()->inRandomOrder()->value('id'),
            'sku' => 'SKU' . fake()->unique()->numerify('######'),
            'barcode' => fake()->unique()->ean13(),
            'variant_name' => "{$color} / {$size}",
            'status' => 'active',
            'option_values_json' => [
                'color' => $color,
                'size' => $size,
            ],
            'cost_price' => round($price * fake()->randomFloat(2, 0.45, 0.75), 2),
            'price' => $price,
            'sale_price' => $salePrice,
            'tax_rate_snapshot' => 10.00,
            'sort_order' => fake()->numberBetween(1, 50),
            'is_default' => false,
            'safety_stock' => fake()->numberBetween(3, 15),
            'sale_starts_at' => $salePrice ? now()->subDays(fake()->numberBetween(1, 10)) : null,
            'sale_ends_at' => $salePrice ? now()->addDays(fake()->numberBetween(5, 30)) : null,
        ];
    }
}
