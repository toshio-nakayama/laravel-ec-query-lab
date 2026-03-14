<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    /**
     * 一括代入を許可する列。
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'member_code',
        'phone',
        'status',
        'points_balance',
        'total_spent_cache',
        'last_order_at',
        'email_verified_at',
    ];

    /**
     * JSON 変換時に隠す列。
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * 型変換定義。
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'points_balance' => 'integer',
            'total_spent_cache' => 'decimal:2',
            'last_order_at' => 'datetime',
        ];
    }

    /**
     * 会員の住所一覧。
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /**
     * 会員のカート一覧。
     */
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * 会員の注文一覧。
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * 会員のレビュー一覧。
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * 会員のお気に入り一覧。
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * 会員が作成した在庫移動履歴。
     */
    public function stockMovementsCreated(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'created_by');
    }
}
