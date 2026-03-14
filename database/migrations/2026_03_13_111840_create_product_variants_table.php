<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * SKU テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();

            // SKU は親商品に属する。
            $table->foreignId('product_id')->comment('親商品ID')->constrained()->cascadeOnDelete();

            // SKU 固有情報。
            $table->string('sku', 80)->unique()->comment('SKU。販売・在庫・外部連携の基本キー');
            $table->string('barcode', 64)->nullable()->unique()->comment('バーコード');
            $table->string('variant_name', 160)->comment('表示名。例: ブラック / M');
            $table->string('status', 20)->default('active')->comment('active|inactive|discontinued');

            // 色やサイズなどのオプション値。
            $table->json('option_values_json')->nullable()->comment('例: {"color":"black","size":"M"}');

            // 価格情報。
            $table->decimal('cost_price', 12, 2)->default(0)->comment('原価');
            $table->decimal('price', 12, 2)->comment('通常販売価格');
            $table->decimal('sale_price', 12, 2)->nullable()->comment('セール価格');
            $table->decimal('margin_amount', 12, 2)->storedAs('(`price` - `cost_price`)')->comment('粗利額の生成列');

            // 税・表示・安全在庫。
            $table->decimal('tax_rate_snapshot', 5, 2)->default(10.00)->comment('SKU 時点の税率');
            $table->unsignedInteger('sort_order')->default(0)->comment('表示順');
            $table->boolean('is_default')->default(false)->comment('既定 SKU か');
            $table->unsignedInteger('safety_stock')->default(0)->comment('安全在庫数');

            // セール期間。
            $table->timestamp('sale_starts_at')->nullable()->comment('セール開始');
            $table->timestamp('sale_ends_at')->nullable()->comment('セール終了');

            $table->timestamps();
            $table->softDeletes();

            // 商品詳細、価格比較、既定 SKU 取得に効く索引。
            $table->index(['product_id', 'status', 'sort_order']);
            $table->index(['product_id', 'is_default']);
            $table->index(['status', 'price']);

            $table->comment('販売最小単位の SKU');
        });
    }

    /**
     * product_variants テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
