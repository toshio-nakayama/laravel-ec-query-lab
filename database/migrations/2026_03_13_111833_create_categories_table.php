<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * カテゴリテーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // 親カテゴリ。自己参照でカテゴリツリーを作る。
            $table->foreignId('parent_id')->nullable()->comment('親カテゴリID。自己参照で階層を作る')->constrained('categories')->nullOnDelete();

            // カテゴリ基本情報。
            $table->string('name', 120)->comment('カテゴリ名');
            $table->string('slug', 160)->unique()->comment('URL 用スラッグ');
            $table->unsignedInteger('sort_order')->default(0)->comment('表示順');
            $table->boolean('is_active')->default(true)->comment('有効カテゴリ');

            $table->timestamps();

            // 階層一覧・表示順に効く索引。
            $table->index(['parent_id', 'sort_order']);
            $table->index(['is_active', 'sort_order']);

            $table->comment('カテゴリ。自己参照でツリー構造を持つ');
        });
    }

    /**
     * categories テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
