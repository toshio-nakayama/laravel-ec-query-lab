<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 決済履歴テーブルを作成する。
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // 注文配下の決済。
            $table->foreignId('order_id')->comment('注文ID')->constrained()->cascadeOnDelete();

            // 決済情報。
            $table->string('payment_no', 40)->unique()->comment('決済番号');
            $table->string('gateway', 40)->comment('決済ゲートウェイ');
            $table->string('transaction_id', 120)->nullable()->comment('外部トランザクションID');
            $table->string('payment_method', 30)->comment('card|bank_transfer|wallet');
            $table->string('status', 20)->default('pending')->comment('pending|authorized|paid|failed|refunded');

            // 金額・日時。
            $table->decimal('amount', 12, 2)->comment('決済金額');
            $table->timestamp('authorized_at')->nullable()->comment('与信日時');
            $table->timestamp('paid_at')->nullable()->comment('決済完了日時');
            $table->timestamp('failed_at')->nullable()->comment('決済失敗日時');

            // ゲートウェイ返却値保存用。
            $table->json('raw_response_json')->nullable()->comment('決済レスポンス JSON');

            $table->timestamps();

            // 決済照会・失敗調査で効く索引。
            $table->index(['order_id', 'status']);
            $table->index(['gateway', 'status', 'paid_at']);
            $table->index(['transaction_id']);

            $table->comment('決済履歴');
        });
    }

    /**
     * payments テーブルを削除する。
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
