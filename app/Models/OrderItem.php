<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'sku_snapshot',
        'variant_name_snapshot',
        'option_values_json',
        'list_price',
        'unit_price',
        'quantity',
        'discount_total',
        'tax_rate',
        'tax_total',
        'is_reviewed',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'option_values_json' => 'array',
            'list_price' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'quantity' => 'integer',
            'discount_total' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'is_reviewed' => 'boolean',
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
     * 商品。
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * SKU。
     */
    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    /**
     * 注文明細に対するレビュー。
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
