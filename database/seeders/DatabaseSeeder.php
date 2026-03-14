<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * シード実行順序。
     */
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            CatalogSeeder::class,
            CustomerSeeder::class,
            OrderFlowSeeder::class,
        ]);
    }
}
