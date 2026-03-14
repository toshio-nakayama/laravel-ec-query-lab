<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'product_id',
        'sku',
        'barcode',
        'variant_name',
        'status',
        'option_values_json',
        'cost_price',
        'price',
        'sale_price',
        'tax_rate_snapshot',
        'sort_order',
        'is_default',
        'safety_stock',
        'sale_starts_at',
        'sale_ends_at',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'option_values_json' => 'array',
            'cost_price' => 'decimal:2',
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'tax_rate_snapshot' => 'decimal:2',
            'sort_order' => 'integer',
            'is_default' => 'boolean',
            'safety_stock' => 'integer',
            'sale_starts_at' => 'datetime',
            'sale_ends_at' => 'datetime',
        ];
    }

    /**
     * 親商品。
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * SKU ごとの倉庫在庫一覧。
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * 在庫移動履歴一覧。
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * カート明細一覧。
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * 注文明細一覧。
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * SKU に対するレビュー一覧。
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
