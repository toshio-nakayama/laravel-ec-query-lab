<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 受注明細テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // 商品や SKU が将来削除されても注文明細は残す。
            $table->foreignId('order_id')->comment('注文ID')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->comment('商品ID。商品削除後も注文履歴を残すため NULL 許容')->constrained()->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->comment('SKU ID。SKU 削除後も注文履歴を残すため NULL 許容')->constrained()->nullOnDelete();

            // 注文時点の商品情報スナップショット。
            $table->string('product_name', 200)->comment('注文時の商品名スナップショット');
            $table->string('sku_snapshot', 80)->comment('注文時の SKU');
            $table->string('variant_name_snapshot', 160)->nullable()->comment('注文時のバリエーション名');
            $table->json('option_values_json')->nullable()->comment('注文時のオプション値 JSON');

            // 価格・数量・税。
            $table->decimal('list_price', 12, 2)->default(0)->comment('値引き前の基準単価');
            $table->decimal('unit_price', 12, 2)->comment('実際の販売単価');
            $table->unsignedInteger('quantity')->comment('数量');
            $table->decimal('discount_total', 12, 2)->default(0)->comment('SKU 単位の値引き額');
            $table->decimal('line_subtotal', 12, 2)->storedAs('(`quantity` * `unit_price`)')->comment('数量 × 販売単価の生成列');
            $table->decimal('tax_rate', 5, 2)->default(10.00)->comment('行税率');
            $table->decimal('tax_total', 12, 2)->default(0)->comment('行税額');

            // レビュー投稿済みフラグ。
            $table->boolean('is_reviewed')->default(false)->comment('レビュー投稿済みか');

            $table->timestamps();

            // 注文明細検索・売上集計で効く索引。
            $table->index(['order_id', 'product_variant_id']);
            $table->index(['product_id']);

            $table->comment('受注明細。商品情報はスナップショットで保持する');
        });
    }

    /**
     * order_items テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
