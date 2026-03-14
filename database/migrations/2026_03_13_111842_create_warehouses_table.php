<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 倉庫マスタを作成する。
     */
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();

            // 倉庫基本情報。
            $table->string('code', 40)->unique()->comment('倉庫コード');
            $table->string('name', 120)->comment('倉庫名');
            $table->string('location_name', 160)->comment('拠点名 / 地域名');
            $table->string('timezone', 64)->default('Asia/Tokyo')->comment('拠点タイムゾーン');
            $table->string('contact_phone', 30)->nullable()->comment('連絡先');
            $table->boolean('is_active')->default(true)->comment('利用中の倉庫か');

            $table->timestamps();

            // 倉庫一覧と有効拠点検索に効く索引。
            $table->index(['is_active', 'name']);

            $table->comment('倉庫マスタ');
        });
    }

    /**
     * warehouses テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
