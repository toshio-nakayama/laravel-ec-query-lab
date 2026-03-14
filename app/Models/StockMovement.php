<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'warehouse_id',
        'product_variant_id',
        'movement_type',
        'quantity_signed',
        'reference_type',
        'reference_id',
        'unit_cost',
        'note',
        'happened_at',
        'created_by',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'quantity_signed' => 'integer',
            'unit_cost' => 'decimal:2',
            'happened_at' => 'datetime',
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

    /**
     * 作成ユーザー。
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
