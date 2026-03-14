<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 受注ヘッダテーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // 受注番号。
            $table->string('order_no', 40)->unique()->comment('注文番号');

            // 退会後でも受注を残せるよう user_id は NULL 許容。
            $table->foreignId('user_id')->nullable()->comment('会員ID。退会後でも注文を残せるよう NULL 許容')->constrained()->nullOnDelete();
            $table->foreignId('billing_address_id')->nullable()->comment('請求先住所ID')->constrained('user_addresses')->nullOnDelete();
            $table->foreignId('shipping_address_id')->nullable()->comment('配送先住所ID')->constrained('user_addresses')->nullOnDelete();

            // 注文・決済・配送の状態管理。
            $table->string('status', 20)->default('pending')->comment('pending|confirmed|packing|shipped|completed|cancelled');
            $table->string('payment_status', 20)->default('pending')->comment('pending|authorized|paid|failed|refunded');
            $table->string('shipment_status', 20)->default('ready')->comment('ready|packed|shipped|delivered|returned|cancelled');

            $table->string('currency', 3)->default('JPY')->comment('通貨');

            // 金額集計。
            $table->decimal('items_subtotal', 12, 2)->default(0)->comment('商品小計');
            $table->decimal('discount_total', 12, 2)->default(0)->comment('割引合計');
            $table->decimal('shipping_fee', 12, 2)->default(0)->comment('送料');
            $table->decimal('tax_total', 12, 2)->default(0)->comment('税額合計');
            $table->decimal('grand_total', 12, 2)->default(0)->comment('請求総額');

            // ポイントとクーポン。
            $table->unsignedInteger('points_used')->default(0)->comment('利用ポイント');
            $table->unsignedInteger('points_earned')->default(0)->comment('獲得ポイント');
            $table->string('coupon_code', 50)->nullable()->comment('利用クーポンコード');

            // ライフサイクル日時。
            $table->timestamp('placed_at')->nullable()->comment('注文日時');
            $table->timestamp('paid_at')->nullable()->comment('入金日時');
            $table->timestamp('cancelled_at')->nullable()->comment('キャンセル日時');

            // 注文時点住所を JSON で保持。
            $table->json('billing_snapshot_json')->nullable()->comment('注文時点の請求先スナップショット');
            $table->json('shipping_snapshot_json')->nullable()->comment('注文時点の配送先スナップショット');

            // 顧客メモと管理者メモ。
            $table->string('note_customer', 255)->nullable()->comment('顧客備考');
            $table->string('note_admin', 255)->nullable()->comment('管理者メモ');

            $table->timestamps();

            // 会員別注文一覧、売上検索、クーポン分析に効く索引。
            $table->index(['user_id', 'status', 'placed_at']);
            $table->index(['payment_status', 'placed_at']);
            $table->index(['shipment_status', 'placed_at']);
            $table->index(['coupon_code', 'placed_at']);

            $table->comment('受注ヘッダ');
        });
    }

    /**
     * orders テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
