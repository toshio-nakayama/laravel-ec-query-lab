<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 商品ヘッダテーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // ブランドは削除されても商品履歴を残せるよう NULL 許容。
            $table->foreignId('brand_id')->nullable()->comment('ブランドID。ブランド削除時は NULL にする')->constrained()->nullOnDelete();

            // 商品基本情報。
            $table->string('name', 200)->comment('商品名');
            $table->string('slug', 220)->unique()->comment('商品 URL 用スラッグ');
            $table->string('product_no', 40)->unique()->comment('商品管理番号');

            // 公開状態や種別。
            $table->string('status', 20)->default('draft')->comment('draft|active|archived');
            $table->string('product_type', 30)->default('physical')->comment('physical|digital|service');
            $table->boolean('is_published')->default(false)->comment('公開中か');
            $table->timestamp('published_at')->nullable()->comment('公開日時');

            // 税・通貨。
            $table->string('tax_class', 30)->default('standard')->comment('税区分');
            $table->decimal('tax_rate', 5, 2)->default(10.00)->comment('税率');
            $table->string('currency', 3)->default('JPY')->comment('通貨');

            // 商品説明。
            $table->text('short_description')->nullable()->comment('一覧向け短文説明');
            $table->longText('description')->nullable()->comment('詳細説明');

            // 柔軟な検索フィルタ用の属性 JSON。
            $table->json('attributes_json')->nullable()->comment('検索条件やフィルタに使う属性 JSON');

            // キャッシュ列。
            $table->unsignedInteger('sort_order')->default(0)->comment('表示順');
            $table->unsignedInteger('review_count_cache')->default(0)->comment('レビュー件数キャッシュ');
            $table->decimal('review_avg_cache', 3, 2)->default(0)->comment('平均評価キャッシュ');
            $table->unsignedInteger('favorite_count_cache')->default(0)->comment('お気に入り件数キャッシュ');

            $table->timestamps();
            $table->softDeletes();

            // 公開商品一覧、ブランド別一覧、管理画面検索に効く索引。
            $table->index(['brand_id', 'status', 'published_at']);
            $table->index(['is_published', 'published_at']);
            $table->index(['status', 'sort_order']);

            // 商品検索の全文索引。
            $table->fullText(['name', 'short_description', 'description'], 'products_search_fulltext');

            $table->comment('商品ヘッダ。SKU 単位の価格や在庫は別テーブルで管理する');
        });
    }

    /**
     * products テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
