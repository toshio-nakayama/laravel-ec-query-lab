<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 在庫移動履歴テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            // どの倉庫のどの SKU が動いたか。
            $table->foreignId('warehouse_id')->comment('倉庫ID')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->comment('SKU ID')->constrained()->cascadeOnDelete();

            // 在庫の増減種別。
            $table->string('movement_type', 20)->comment('receive|sale|return|adjust|reserve|release');
            $table->integer('quantity_signed')->comment('増減数。入庫は +、出庫は -');

            // どの業務イベント由来かを追えるようにする。
            $table->string('reference_type', 30)->nullable()->comment('参照元種別。例: order');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('参照元 ID');

            // 原価やメモ。
            $table->decimal('unit_cost', 12, 2)->nullable()->comment('移動時点の単価');
            $table->string('note', 255)->nullable()->comment('補足メモ');
            $table->timestamp('happened_at')->comment('発生日時');

            // 操作ユーザー。
            $table->foreignId('created_by')->nullable()->comment('作成ユーザー')->constrained('users')->nullOnDelete();

            $table->timestamps();

            // 履歴検索や監査用途で効く索引。
            $table->index(['product_variant_id', 'happened_at']);
            $table->index(['warehouse_id', 'happened_at']);
            $table->index(['reference_type', 'reference_id']);
            $table->index(['movement_type', 'happened_at']);

            $table->comment('在庫移動履歴。監査や差異調査の基点になる');
        });
    }

    /**
     * stock_movements テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
