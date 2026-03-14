<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * カートヘッダテーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // ログイン会員カートとゲストカートを両対応にする。
            $table->foreignId('user_id')->nullable()->comment('ログイン会員のカート')->constrained()->nullOnDelete();
            $table->string('guest_token', 100)->nullable()->unique()->comment('ゲストカート用トークン');

            // カート状態。
            $table->string('status', 20)->default('active')->comment('active|converted|abandoned');
            $table->timestamp('locked_at')->nullable()->comment('注文変換時などのロック時刻');

            $table->timestamps();

            // 会員別カート一覧や放棄カート検索に効く索引。
            $table->index(['user_id', 'status']);
            $table->index(['status', 'updated_at']);

            $table->comment('カートヘッダ');
        });
    }

    /**
     * carts テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
