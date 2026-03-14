<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 配送テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            // 注文ごとの出荷情報。
            $table->foreignId('order_id')->comment('注文ID')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->nullable()->comment('出荷倉庫ID')->constrained()->nullOnDelete();

            // 配送情報。
            $table->string('shipment_no', 40)->unique()->comment('出荷番号');
            $table->string('carrier', 40)->comment('配送会社');
            $table->string('tracking_no', 120)->nullable()->unique()->comment('追跡番号');
            $table->string('status', 20)->default('ready')->comment('ready|packed|shipped|delivered|returned|cancelled');

            // 日時・送料。
            $table->timestamp('shipped_at')->nullable()->comment('出荷日時');
            $table->timestamp('delivered_at')->nullable()->comment('配達完了日時');
            $table->decimal('shipping_fee', 12, 2)->default(0)->comment('実送料');

            // 配送 API 連携情報。
            $table->json('payload_json')->nullable()->comment('配送 API 連携情報 JSON');

            $table->timestamps();

            // 出荷追跡や倉庫別出荷一覧で効く索引。
            $table->index(['order_id', 'status']);
            $table->index(['warehouse_id', 'status']);

            $table->comment('配送テーブル');
        });
    }

    /**
     * shipments テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
