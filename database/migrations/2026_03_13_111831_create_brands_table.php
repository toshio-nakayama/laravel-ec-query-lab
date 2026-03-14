<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ブランドマスタを作成する。
     */
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();

            // ブランド基本情報。
            $table->string('name', 120)->comment('ブランド表示名');
            $table->string('slug', 140)->unique()->comment('URL 用スラッグ');
            $table->string('code', 40)->unique()->comment('内部管理コード');
            $table->text('description')->nullable()->comment('ブランド説明');
            $table->boolean('is_active')->default(true)->comment('有効ブランドかどうか');

            $table->timestamps();

            // 有効ブランドの一覧・管理画面検索で効く索引。
            $table->index(['is_active', 'name']);

            $table->comment('ブランドマスタ');
        });
    }

    /**
     * brands テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
