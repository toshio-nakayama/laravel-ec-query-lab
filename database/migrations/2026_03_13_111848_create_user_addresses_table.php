<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 会員住所録テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();

            // 会員ごとの配送先・請求先を管理する。
            $table->foreignId('user_id')->comment('会員ID')->constrained()->cascadeOnDelete();

            // 住所属性。
            $table->string('address_type', 20)->default('shipping')->comment('shipping|billing|other');
            $table->string('label', 80)->nullable()->comment('自宅 / 勤務先など');
            $table->string('recipient_name', 120)->comment('受取人名');
            $table->string('phone', 30)->comment('配送先電話番号');
            $table->string('postal_code', 20)->comment('郵便番号');
            $table->string('prefecture', 80)->comment('都道府県');
            $table->string('city', 120)->comment('市区町村');
            $table->string('address_line1', 255)->comment('町名・番地');
            $table->string('address_line2', 255)->nullable()->comment('建物名・部屋番号');
            $table->string('country_code', 2)->default('JP')->comment('国コード');

            // 既定住所や有効フラグ。
            $table->boolean('is_default')->default(false)->comment('既定住所');
            $table->boolean('is_active')->default(true)->comment('利用可能住所');
            $table->string('delivery_note', 255)->nullable()->comment('配送メモ');

            $table->timestamps();

            // 会員の住所一覧取得で効く索引。
            $table->index(['user_id', 'address_type', 'is_default']);
            $table->index(['user_id', 'is_active']);

            $table->comment('会員住所録');
        });
    }

    /**
     * user_addresses テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};
