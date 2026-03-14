<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'code',
        'name',
        'location_name',
        'timezone',
        'contact_phone',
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
     * 倉庫在庫一覧。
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
     * 出荷一覧。
     */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
