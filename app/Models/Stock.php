<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'warehouse_id',
        'product_variant_id',
        'quantity_available',
        'quantity_reserved',
        'reorder_point',
        'reorder_quantity',
        'inbound_quantity',
        'last_counted_at',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'quantity_available' => 'integer',
            'quantity_reserved' => 'integer',
            'reorder_point' => 'integer',
            'reorder_quantity' => 'integer',
            'inbound_quantity' => 'integer',
            'last_counted_at' => 'datetime',
        ];
    }

    /**
     * 倉庫。
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * SKU。
     */
    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
