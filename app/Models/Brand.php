<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'name',
        'slug',
        'code',
        'description',
        'is_active',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * ブランド配下の商品一覧。
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
