<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * 商品・SKU・在庫を投入する。
     */
    public function run(): void
    {
        $brandMap = Brand::query()->pluck('id', 'code');
        $categoryMap = Category::query()->pluck('id', 'slug');
        $warehouses = Warehouse::query()->get();

        // まずは意味のある固定商品を入れる。
        foreach ($this->templates() as $template) {
            $product = Product::query()->updateOrCreate(
                ['product_no' => $template['product_no']],
                [
                    'brand_id' => $brandMap[$template['brand_code']] ?? null,
                    'name' => $template['name'],
                    'slug' => $template['slug'],
                    'status' => 'active',
                    'product_type' => 'physical',
                    'is_published' => true,
                    'published_at' => now()->subDays($template['published_days_ago']),
                    'tax_class' => 'standard',
                    'tax_rate' => 10.00,
                    'currency' => 'JPY',
                    'short_description' => $template['short_description'],
                    'description' => $template['description'],
                    'attributes_json' => $template['attributes_json'],
                    'sort_order' => $template['sort_order'],
                ]
            );

            $this->replaceProductCategories($product->id, $template['categories'], $categoryMap);

            foreach ($template['variants'] as $index => $variantData) {
                $variant = ProductVariant::query()->updateOrCreate(
                    ['sku' => $variantData['sku']],
                    [
                        'product_id' => $product->id,
                        'barcode' => $variantData['barcode'] ?? null,
                        'variant_name' => $variantData['variant_name'],
                        'status' => 'active',
                        'option_values_json' => $variantData['option_values_json'],
                        'cost_price' => $variantData['cost_price'],
                        'price' => $variantData['price'],
                        'sale_price' => $variantData['sale_price'],
                        'tax_rate_snapshot' => 10.00,
                        'sort_order' => $index + 1,
                        'is_default' => $index === 0,
                        'safety_stock' => $variantData['safety_stock'],
                        'sale_starts_at' => $variantData['sale_price'] ? now()->subDays(5) : null,
                        'sale_ends_at' => $variantData['sale_price'] ? now()->addDays(14) : null,
                    ]
                );

                $this->seedStocksForVariant($variant->id, $warehouses);
            }
        }

        // JOIN や集計が面白くなるようにランダム商品も追加する。
        $leafCategorySlugs = collect([
            'audio',
            'computer',
            'accessories',
            'furniture',
            'tops',
            'bags',
            'camping',
            'beverage',
        ]);

        Product::factory()
            ->count(24)
            ->create()
            ->each(function (Product $product) use ($categoryMap, $leafCategorySlugs, $warehouses) {
                $pickCount = fake()->numberBetween(1, 2);
                $pickedSlugs = $leafCategorySlugs->shuffle()->take($pickCount)->values()->all();

                $extraRootSlug = match ($pickedSlugs[0]) {
                    'audio', 'computer', 'accessories' => 'electronics',
                    'furniture' => 'home',
                    'tops', 'bags' => 'fashion',
                    'camping' => 'outdoor',
                    default => 'food',
                };

                $this->replaceProductCategories(
                    $product->id,
                    array_values(array_unique([$pickedSlugs[0], $extraRootSlug, ...$pickedSlugs])),
                    $categoryMap
                );

                $variantCount = fake()->numberBetween(1, 4);

                for ($i = 1; $i <= $variantCount; $i++) {
                    $variant = ProductVariant::factory()->create([
                        'product_id' => $product->id,
                        'sku' => 'RND-' . Str::upper(fake()->unique()->bothify('??#####')),
                        'tax_rate_snapshot' => 10.00,
                        'sort_order' => $i,
                        'is_default' => $i === 1,
                    ]);

                    $this->seedStocksForVariant($variant->id, $warehouses);
                }
            });
    }

    /**
     * 固定商品テンプレート。
     */
    private function templates(): array
    {
        return [
            [
                'brand_code' => 'KRTECH',
                'product_no' => 'KT-HP-001',
                'name' => 'KuroTech ノイズキャンセリングヘッドホン ZX-100',
                'slug' => 'kurotech-zx100-headphone',
                'short_description' => '通勤・在宅ワーク向けの定番ワイヤレスヘッドホン',
                'description' => '強めのノイズキャンセリングと軽量設計を両立した定番モデル。通勤・在宅会議・学習用途を幅広くカバーします。',
                'attributes_json' => ['wireless' => true, 'battery_hours' => 32, 'category' => 'audio'],
                'categories' => ['audio', 'electronics'],
                'sort_order' => 10,
                'published_days_ago' => 80,
                'variants' => [
                    [
                        'sku' => 'KT-ZX100-BLK',
                        'variant_name' => 'ブラック',
                        'option_values_json' => ['color' => 'Black'],
                        'cost_price' => 9200,
                        'price' => 19800,
                        'sale_price' => 17800,
                        'safety_stock' => 8,
                    ],
                    [
                        'sku' => 'KT-ZX100-WHT',
                        'variant_name' => 'ホワイト',
                        'option_values_json' => ['color' => 'White'],
                        'cost_price' => 9200,
                        'price' => 19800,
                        'sale_price' => null,
                        'safety_stock' => 8,
                    ],
                ],
            ],
            [
                'brand_code' => 'KRTECH',
                'product_no' => 'KT-MN-027',
                'name' => 'KuroTech 27インチ 4K モニター ViewOne 27',
                'slug' => 'kurotech-viewone-27',
                'short_description' => '作業領域を広く取りたい人向けの 27 インチ 4K モニター',
                'description' => '在宅勤務やクリエイティブ用途に向いた 27 インチ 4K モデル。USB-C 給電対応の上位 SKU も用意しています。',
                'attributes_json' => ['panel' => 'IPS', 'resolution' => '4K', 'size' => 27],
                'categories' => ['computer', 'electronics'],
                'sort_order' => 20,
                'published_days_ago' => 65,
                'variants' => [
                    [
                        'sku' => 'KT-VO27-STD',
                        'variant_name' => '標準スタンド',
                        'option_values_json' => ['bundle' => 'standard'],
                        'cost_price' => 23800,
                        'price' => 49800,
                        'sale_price' => 45800,
                        'safety_stock' => 4,
                    ],
                    [
                        'sku' => 'KT-VO27-ARM',
                        'variant_name' => 'モニターアームセット',
                        'option_values_json' => ['bundle' => 'arm-set'],
                        'cost_price' => 26800,
                        'price' => 55800,
                        'sale_price' => null,
                        'safety_stock' => 3,
                    ],
                ],
            ],
            [
                'brand_code' => 'LUMHOME',
                'product_no' => 'LH-DSK-120',
                'name' => 'Lumiere Home オークデスク Arc Desk 120',
                'slug' => 'lumiere-home-arc-desk-120',
                'short_description' => 'ホームオフィス向けのシンプルな 120cm デスク',
                'description' => 'PC ワークにも学習机にも使いやすいオーク調デスク。ナチュラル色とウォールナット色を用意しています。',
                'attributes_json' => ['width_cm' => 120, 'material' => 'oak', 'assembly' => 'required'],
                'categories' => ['furniture', 'home'],
                'sort_order' => 30,
                'published_days_ago' => 120,
                'variants' => [
                    [
                        'sku' => 'LH-ARC120-NAT',
                        'variant_name' => 'ナチュラル',
                        'option_values_json' => ['color' => 'Natural'],
                        'cost_price' => 11800,
                        'price' => 24800,
                        'sale_price' => 22800,
                        'safety_stock' => 3,
                    ],
                    [
                        'sku' => 'LH-ARC120-WAL',
                        'variant_name' => 'ウォールナット',
                        'option_values_json' => ['color' => 'Walnut'],
                        'cost_price' => 11800,
                        'price' => 24800,
                        'sale_price' => null,
                        'safety_stock' => 3,
                    ],
                ],
            ],
            [
                'brand_code' => 'TRAILN',
                'product_no' => 'TN-BTL-500',
                'name' => 'TrailNest ステンレスボトル Trek Bottle 500ml',
                'slug' => 'trailnest-trek-bottle-500',
                'short_description' => '日常でもキャンプでも使いやすい 500ml ボトル',
                'description' => '保温保冷のバランスが良く、普段使いしやすいステンレスボトル。アウトドアカテゴリの入口商品として人気です。',
                'attributes_json' => ['capacity_ml' => 500, 'material' => 'stainless'],
                'categories' => ['camping', 'outdoor'],
                'sort_order' => 40,
                'published_days_ago' => 45,
                'variants' => [
                    [
                        'sku' => 'TN-TB500-SLV',
                        'variant_name' => 'シルバー',
                        'option_values_json' => ['color' => 'Silver'],
                        'cost_price' => 900,
                        'price' => 2800,
                        'sale_price' => null,
                        'safety_stock' => 12,
                    ],
                    [
                        'sku' => 'TN-TB500-BLK',
                        'variant_name' => 'ブラック',
                        'option_values_json' => ['color' => 'Black'],
                        'cost_price' => 900,
                        'price' => 2800,
                        'sale_price' => 2480,
                        'safety_stock' => 12,
                    ],
                ],
            ],
            [
                'brand_code' => 'DAILYL',
                'product_no' => 'DL-SHT-CLS',
                'name' => 'Daily Loom オックスフォードシャツ Classic Fit',
                'slug' => 'daily-loom-oxford-shirt-classic-fit',
                'short_description' => 'ビジネスカジュアルで使いやすい定番シャツ',
                'description' => 'シーズンを問わず着やすいオックスフォードシャツ。サイズ違いを大量に作って JOIN・在庫管理の練習に向いています。',
                'attributes_json' => ['material' => 'cotton', 'fit' => 'classic'],
                'categories' => ['tops', 'fashion'],
                'sort_order' => 50,
                'published_days_ago' => 90,
                'variants' => [
                    [
                        'sku' => 'DL-CLS-BLU-M',
                        'variant_name' => 'ブルー / M',
                        'option_values_json' => ['color' => 'Blue', 'size' => 'M'],
                        'cost_price' => 2200,
                        'price' => 5900,
                        'sale_price' => 5200,
                        'safety_stock' => 10,
                    ],
                    [
                        'sku' => 'DL-CLS-BLU-L',
                        'variant_name' => 'ブルー / L',
                        'option_values_json' => ['color' => 'Blue', 'size' => 'L'],
                        'cost_price' => 2200,
                        'price' => 5900,
                        'sale_price' => null,
                        'safety_stock' => 10,
                    ],
                    [
                        'sku' => 'DL-CLS-WHT-M',
                        'variant_name' => 'ホワイト / M',
                        'option_values_json' => ['color' => 'White', 'size' => 'M'],
                        'cost_price' => 2200,
                        'price' => 5900,
                        'sale_price' => null,
                        'safety_stock' => 10,
                    ],
                    [
                        'sku' => 'DL-CLS-WHT-L',
                        'variant_name' => 'ホワイト / L',
                        'option_values_json' => ['color' => 'White', 'size' => 'L'],
                        'cost_price' => 2200,
                        'price' => 5900,
                        'sale_price' => 5200,
                        'safety_stock' => 10,
                    ],
                ],
            ],
            [
                'brand_code' => 'BEANHB',
                'product_no' => 'BH-COF-200',
                'name' => 'Bean Harbor 自家焙煎ブレンド 200g',
                'slug' => 'bean-harbor-house-blend-200g',
                'short_description' => '毎日飲みやすい中深煎りのブレンドコーヒー',
                'description' => '豆のまま / 中挽きの 2 SKU で運用。食品系 SKU の例として使えます。',
                'attributes_json' => ['weight_g' => 200, 'roast' => 'medium-dark'],
                'categories' => ['beverage', 'food'],
                'sort_order' => 60,
                'published_days_ago' => 30,
                'variants' => [
                    [
                        'sku' => 'BH-BLEND-200-BEAN',
                        'variant_name' => '豆のまま',
                        'option_values_json' => ['grind' => 'bean'],
                        'cost_price' => 650,
                        'price' => 1480,
                        'sale_price' => null,
                        'safety_stock' => 20,
                    ],
                    [
                        'sku' => 'BH-BLEND-200-MED',
                        'variant_name' => '中挽き',
                        'option_values_json' => ['grind' => 'medium'],
                        'cost_price' => 650,
                        'price' => 1480,
                        'sale_price' => 1380,
                        'safety_stock' => 20,
                    ],
                ],
            ],
            [
                'brand_code' => 'BLUEHB',
                'product_no' => 'BH-TOTE-001',
                'name' => 'Blue Harbor レザートート Metro Tote',
                'slug' => 'blue-harbor-metro-tote',
                'short_description' => '通勤と普段使いを兼ねるレザートート',
                'description' => 'A4 が入るサイズ感で定番人気。バッグカテゴリの売れ筋として使います。',
                'attributes_json' => ['material' => 'leather', 'capacity' => 'A4'],
                'categories' => ['bags', 'fashion'],
                'sort_order' => 70,
                'published_days_ago' => 70,
                'variants' => [
                    [
                        'sku' => 'BH-MTOTE-BLK',
                        'variant_name' => 'ブラック',
                        'option_values_json' => ['color' => 'Black'],
                        'cost_price' => 5800,
                        'price' => 12800,
                        'sale_price' => null,
                        'safety_stock' => 5,
                    ],
                    [
                        'sku' => 'BH-MTOTE-BRN',
                        'variant_name' => 'ブラウン',
                        'option_values_json' => ['color' => 'Brown'],
                        'cost_price' => 5800,
                        'price' => 12800,
                        'sale_price' => 11800,
                        'safety_stock' => 5,
                    ],
                ],
            ],
            [
                'brand_code' => 'KRTECH',
                'product_no' => 'KT-KB-084',
                'name' => 'KuroTech メカニカルキーボード TypeFlow 84',
                'slug' => 'kurotech-typeflow-84',
                'short_description' => '省スペース配列の定番メカニカルキーボード',
                'description' => 'JP / US 配列の 2 SKU。PC 周辺機器系の検索やサブクエリ検証に向きます。',
                'attributes_json' => ['switch' => 'tactile', 'layout' => '84'],
                'categories' => ['accessories', 'computer'],
                'sort_order' => 80,
                'published_days_ago' => 50,
                'variants' => [
                    [
                        'sku' => 'KT-TF84-JP',
                        'variant_name' => 'JP 配列',
                        'option_values_json' => ['layout' => 'JP'],
                        'cost_price' => 5200,
                        'price' => 11800,
                        'sale_price' => 10800,
                        'safety_stock' => 6,
                    ],
                    [
                        'sku' => 'KT-TF84-US',
                        'variant_name' => 'US 配列',
                        'option_values_json' => ['layout' => 'US'],
                        'cost_price' => 5200,
                        'price' => 11800,
                        'sale_price' => null,
                        'safety_stock' => 6,
                    ],
                ],
            ],
        ];
    }

    /**
     * 商品にカテゴリを付け直す。
     */
    private function replaceProductCategories(int $productId, array $categorySlugs, Collection $categoryMap): void
    {
        DB::table('product_categories')->where('product_id', $productId)->delete();

        $rows = [];

        foreach ($categorySlugs as $index => $slug) {
            $categoryId = $categoryMap->get($slug);

            if (! $categoryId) {
                continue;
            }

            $rows[] = [
                'product_id' => $productId,
                'category_id' => $categoryId,
                'is_primary' => $index === 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($rows !== []) {
            DB::table('product_categories')->insert($rows);
        }
    }

    /**
     * SKU ごとの倉庫在庫を作る。
     */
    private function seedStocksForVariant(int $variantId, Collection $warehouses): void
    {
        foreach ($warehouses as $index => $warehouse) {
            Stock::query()->updateOrCreate(
                [
                    'warehouse_id' => $warehouse->id,
                    'product_variant_id' => $variantId,
                ],
                [
                    'quantity_available' => $index === 0 ? fake()->numberBetween(40, 120) : fake()->numberBetween(8, 45),
                    'quantity_reserved' => 0,
                    'reorder_point' => fake()->numberBetween(3, 12),
                    'reorder_quantity' => fake()->numberBetween(12, 40),
                    'inbound_quantity' => fake()->boolean(20) ? fake()->numberBetween(0, 20) : 0,
                    'last_counted_at' => now()->subDays(fake()->numberBetween(1, 60)),
                ]
            );
        }
    }
}
