<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'brand_id',
        'name',
        'slug',
        'product_no',
        'status',
        'product_type',
        'is_published',
        'published_at',
        'tax_class',
        'tax_rate',
        'currency',
        'short_description',
        'description',
        'attributes_json',
        'sort_order',
        'review_count_cache',
        'review_avg_cache',
        'favorite_count_cache',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'tax_rate' => 'decimal:2',
            'attributes_json' => 'array',
            'sort_order' => 'integer',
            'review_count_cache' => 'integer',
            'review_avg_cache' => 'decimal:2',
            'favorite_count_cache' => 'integer',
        ];
    }

    /**
     * ブランド。
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * 商品カテゴリ中間テーブルへの直接 relation。
     */
    public function productCategories(): HasMany
    {
        return $this->hasMany(ProductCategory::class);
    }

    /**
     * 商品に紐づくカテゴリ一覧。
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'product_categories')
            ->withPivot(['is_primary'])
            ->withTimestamps();
    }

    /**
     * SKU 一覧。
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * レビュー一覧。
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * 承認済みレビューだけを返す relation。
     * Query Lab の withCount / withAvg に使える。
     */
    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    /**
     * お気に入り一覧。
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * 売上集計用の注文明細 relation。
     */
    public function soldOrderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    /**
     * 公開中商品の共通スコープ。
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('products.is_published', true)->whereNull('products.deleted_at');
    }
}
