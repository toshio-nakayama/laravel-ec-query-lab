<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCategory extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'product_id',
        'category_id',
        'is_primary',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    /**
     * 商品。
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * カテゴリ。
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
