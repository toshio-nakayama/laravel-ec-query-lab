<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * カート明細テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            // 商品ページへの逆引きを速くするため product_id も冗長保持。
            $table->foreignId('cart_id')->comment('カートID')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->comment('商品ID。商品ページへの逆引きを速くするため冗長保持')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->comment('SKU ID')->constrained()->cascadeOnDelete();

            // 投入時点の数量と価格。
            $table->unsignedInteger('quantity')->default(1)->comment('数量');
            $table->decimal('unit_price', 12, 2)->comment('投入時点の単価');
            $table->boolean('selected')->default(true)->comment('一時的な選択状態');
            $table->timestamp('added_at')->nullable()->comment('投入日時');

            $table->timestamps();

            // 同一カート内で同一 SKU を重複登録しない。
            $table->unique(['cart_id', 'product_variant_id']);

            // カート追加順や SKU 別参照で効く索引。
            $table->index(['product_variant_id', 'added_at']);

            $table->comment('カート明細');
        });
    }

    /**
     * cart_items テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
