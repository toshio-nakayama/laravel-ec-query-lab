<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'order_id',
        'payment_no',
        'gateway',
        'transaction_id',
        'payment_method',
        'status',
        'amount',
        'authorized_at',
        'paid_at',
        'failed_at',
        'raw_response_json',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'authorized_at' => 'datetime',
            'paid_at' => 'datetime',
            'failed_at' => 'datetime',
            'raw_response_json' => 'array',
        ];
    }

    /**
     * 親注文。
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
