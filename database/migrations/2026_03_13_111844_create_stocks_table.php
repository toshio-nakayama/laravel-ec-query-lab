<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 倉庫 x SKU 在庫テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();

            // 倉庫ごと・SKU ごとの在庫。
            $table->foreignId('warehouse_id')->comment('倉庫ID')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->comment('SKU ID')->constrained()->cascadeOnDelete();

            // 物理在庫と引当在庫。
            $table->integer('quantity_available')->default(0)->comment('物理在庫数');
            $table->integer('quantity_reserved')->default(0)->comment('引当済み在庫数');
            $table->integer('available_to_sell')->storedAs('(`quantity_available` - `quantity_reserved`)')->comment('販売可能在庫数の生成列');

            // 発注補助情報。
            $table->integer('reorder_point')->default(0)->comment('発注点');
            $table->integer('reorder_quantity')->default(0)->comment('推奨発注量');
            $table->integer('inbound_quantity')->default(0)->comment('入荷予定数');
            $table->timestamp('last_counted_at')->nullable()->comment('棚卸日時');

            $table->timestamps();

            // 同じ倉庫・同じ SKU の在庫は一意。
            $table->unique(['warehouse_id', 'product_variant_id']);

            // 在庫検索・欠品検知に効く索引。
            $table->index(['product_variant_id', 'available_to_sell']);
            $table->index(['warehouse_id', 'available_to_sell']);
            $table->index(['product_variant_id', 'reorder_point']);

            $table->comment('倉庫 x SKU ごとの在庫テーブル');
        });
    }

    /**
     * stocks テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
