<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 商品とカテゴリの中間テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();

            // 商品とカテゴリの多対多。
            $table->foreignId('product_id')->comment('商品ID')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->comment('カテゴリID')->constrained()->cascadeOnDelete();

            // 主カテゴリかどうか。
            $table->boolean('is_primary')->default(false)->comment('主カテゴリかどうか');

            $table->timestamps();

            // 同じ商品に同じカテゴリが二重に入らないようにする。
            $table->unique(['product_id', 'category_id']);

            // カテゴリ軸での商品一覧に効く索引。
            $table->index(['category_id', 'is_primary']);

            $table->comment('商品とカテゴリの多対多中間テーブル');
        });
    }

    /**
     * product_categories テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};
