<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * 固定マスタを投入する。
     */
    public function run(): void
    {
        $now = now();

        // ブランドは意味のある固定値を入れておく。
        Brand::upsert([
            [
                'code' => 'KRTECH',
                'name' => 'KuroTech',
                'slug' => 'kurotech',
                'description' => '家電・PC 周辺機器を扱う主力ブランド',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'LUMHOME',
                'name' => 'Lumiere Home',
                'slug' => 'lumiere-home',
                'description' => '家具・インテリア系ブランド',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'TRAILN',
                'name' => 'TrailNest',
                'slug' => 'trailnest',
                'description' => 'アウトドア・キャンプ用品ブランド',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'DAILYL',
                'name' => 'Daily Loom',
                'slug' => 'daily-loom',
                'description' => 'ベーシックウェアブランド',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'BEANHB',
                'name' => 'Bean Harbor',
                'slug' => 'bean-harbor',
                'description' => '食品・コーヒー系ブランド',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'BLUEHB',
                'name' => 'Blue Harbor',
                'slug' => 'blue-harbor',
                'description' => 'レザー・バッグ系ブランド',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['code'], ['name', 'slug', 'description', 'is_active', 'updated_at']);

        // カテゴリは親から先に投入する。
        $categories = [
            ['slug' => 'electronics', 'name' => '家電・デジタル', 'parent_slug' => null, 'sort_order' => 10],
            ['slug' => 'audio', 'name' => 'オーディオ', 'parent_slug' => 'electronics', 'sort_order' => 11],
            ['slug' => 'computer', 'name' => 'PC・モニター', 'parent_slug' => 'electronics', 'sort_order' => 12],
            ['slug' => 'accessories', 'name' => '周辺機器', 'parent_slug' => 'electronics', 'sort_order' => 13],

            ['slug' => 'home', 'name' => 'ホーム', 'parent_slug' => null, 'sort_order' => 20],
            ['slug' => 'furniture', 'name' => '家具', 'parent_slug' => 'home', 'sort_order' => 21],

            ['slug' => 'fashion', 'name' => 'ファッション', 'parent_slug' => null, 'sort_order' => 30],
            ['slug' => 'tops', 'name' => 'トップス', 'parent_slug' => 'fashion', 'sort_order' => 31],
            ['slug' => 'bags', 'name' => 'バッグ', 'parent_slug' => 'fashion', 'sort_order' => 32],

            ['slug' => 'outdoor', 'name' => 'アウトドア', 'parent_slug' => null, 'sort_order' => 40],
            ['slug' => 'camping', 'name' => 'キャンプ用品', 'parent_slug' => 'outdoor', 'sort_order' => 41],

            ['slug' => 'food', 'name' => '食品', 'parent_slug' => null, 'sort_order' => 50],
            ['slug' => 'beverage', 'name' => '飲料・コーヒー', 'parent_slug' => 'food', 'sort_order' => 51],
        ];

        foreach ($categories as $row) {
            $parentId = $row['parent_slug']
                ? Category::query()->where('slug', $row['parent_slug'])->value('id')
                : null;

            Category::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'parent_id' => $parentId,
                    'name' => $row['name'],
                    'sort_order' => $row['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        // 倉庫も固定マスタで意味のある値を入れる。
        Warehouse::upsert([
            [
                'code' => 'TOKYO-01',
                'name' => '東日本メイン倉庫',
                'location_name' => '東京',
                'timezone' => 'Asia/Tokyo',
                'contact_phone' => '03-1111-1111',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'OSAKA-01',
                'name' => '西日本倉庫',
                'location_name' => '大阪',
                'timezone' => 'Asia/Tokyo',
                'contact_phone' => '06-2222-2222',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'FUKUOKA-01',
                'name' => '九州倉庫',
                'location_name' => '福岡',
                'timezone' => 'Asia/Tokyo',
                'contact_phone' => '092-333-3333',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['code'], ['name', 'location_name', 'timezone', 'contact_phone', 'is_active', 'updated_at']);
    }
}
