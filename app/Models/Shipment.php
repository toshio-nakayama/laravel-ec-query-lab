<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'order_id',
        'warehouse_id',
        'shipment_no',
        'carrier',
        'tracking_no',
        'status',
        'shipped_at',
        'delivered_at',
        'shipping_fee',
        'payload_json',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'shipping_fee' => 'decimal:2',
            'payload_json' => 'array',
        ];
    }

    /**
     * 親注文。
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * 出荷倉庫。
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }
}
