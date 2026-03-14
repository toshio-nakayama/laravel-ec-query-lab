<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * お気に入りテーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();

            // 会員ごとのお気に入り商品。
            $table->foreignId('user_id')->comment('会員ID')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->comment('商品ID')->constrained()->cascadeOnDelete();

            $table->timestamps();

            // 同じ会員が同じ商品を二重登録しない。
            $table->unique(['user_id', 'product_id']);

            // 商品人気順の集計で効く索引。
            $table->index(['product_id', 'created_at']);

            $table->comment('お気に入り');
        });
    }

    /**
     * wishlists テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
