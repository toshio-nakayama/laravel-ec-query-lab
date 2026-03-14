<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'order_no',
        'user_id',
        'billing_address_id',
        'shipping_address_id',
        'status',
        'payment_status',
        'shipment_status',
        'currency',
        'items_subtotal',
        'discount_total',
        'shipping_fee',
        'tax_total',
        'grand_total',
        'points_used',
        'points_earned',
        'coupon_code',
        'placed_at',
        'paid_at',
        'cancelled_at',
        'billing_snapshot_json',
        'shipping_snapshot_json',
        'note_customer',
        'note_admin',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'items_subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'points_used' => 'integer',
            'points_earned' => 'integer',
            'placed_at' => 'datetime',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'billing_snapshot_json' => 'array',
            'shipping_snapshot_json' => 'array',
        ];
    }

    /**
     * 注文会員。
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 請求先住所。
     */
    public function billingAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'billing_address_id');
    }

    /**
     * 配送先住所。
     */
    public function shippingAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'shipping_address_id');
    }

    /**
     * 注文明細一覧。
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * 決済一覧。
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * 出荷一覧。
     */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
