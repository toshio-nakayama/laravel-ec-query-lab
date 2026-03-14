<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * レビューテーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // 投稿会員・対象商品・対象 SKU・購入実績根拠。
            $table->foreignId('user_id')->comment('投稿会員')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->comment('対象商品')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->comment('対象 SKU')->constrained()->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->comment('検証済み購入の根拠となる注文明細')->constrained('order_items')->nullOnDelete();

            // 評価内容。
            $table->unsignedTinyInteger('rating')->comment('1〜5');
            $table->string('title', 150)->nullable()->comment('レビュータイトル');
            $table->text('body')->nullable()->comment('レビュー本文');

            // 承認状態。
            $table->string('status', 20)->default('pending')->comment('pending|approved|rejected');
            $table->boolean('is_verified_purchase')->default(false)->comment('購入者レビューか');
            $table->timestamp('approved_at')->nullable()->comment('承認日時');

            $table->timestamps();

            // 同じ会員が同じ注文明細に複数レビューを付けない。
            $table->unique(['user_id', 'order_item_id'], 'reviews_user_order_item_unique');

            // 商品別レビュー一覧や星評価分析で効く索引。
            $table->index(['product_id', 'status', 'rating']);
            $table->index(['user_id', 'created_at']);

            // レビュー本文検索の全文索引。
            $table->fullText(['title', 'body'], 'reviews_search_fulltext');

            $table->comment('レビュー');
        });
    }

    /**
     * reviews テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
