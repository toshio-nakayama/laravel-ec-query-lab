<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 既存 users テーブルに EC 会員向けの補助列を追加する。
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 問い合わせ対応や管理画面検索で使う会員番号。
            $table->string('member_code', 40)->nullable()->after('email')->comment('会員番号。問い合わせ、管理画面検索、CSV連携で使う');

            // 会員の代表電話番号。
            $table->string('phone', 30)->nullable()->after('member_code')->comment('代表電話番号');

            // 会員状態。
            $table->string('status', 20)->default('active')->after('phone')->comment('会員状態: active|inactive|suspended');

            // 現在ポイント残高。
            $table->unsignedInteger('points_balance')->default(0)->after('status')->comment('現在のポイント残高');

            // 重い集計を避けるための累計購入額キャッシュ。
            $table->decimal('total_spent_cache', 12, 2)->default(0)->after('points_balance')->comment('累計購入額キャッシュ。重い集計を減らすための列');

            // 最終注文日時キャッシュ。
            $table->timestamp('last_order_at')->nullable()->after('total_spent_cache')->comment('最終注文日時キャッシュ');

            // 会員番号は一意。状態と最終注文日は管理画面検索で使いやすいように索引化。
            $table->unique('member_code');
            $table->index(['status', 'last_order_at']);
        });
    }

    /**
     * users テーブルに追加した列を巻き戻す。
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['member_code']);
            $table->dropIndex(['status', 'last_order_at']);
            $table->dropColumn(['member_code', 'phone', 'status', 'points_balance', 'total_spent_cache', 'last_order_at']);
        });
    }
};
