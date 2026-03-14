<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * 受注ヘッダを生成する。
     */
    public function definition(): array
    {
        return [
            'order_no' => 'ORD' . now()->format('ymd') . fake()->unique()->numerify('######'),
            'user_id' => User::query()->inRandomOrder()->value('id'),
            'billing_address_id' => null,
            'shipping_address_id' => null,
            'status' => 'pending',
            'payment_status' => 'pending',
            'shipment_status' => 'ready',
            'currency' => 'JPY',
            'items_subtotal' => 0,
            'discount_total' => 0,
            'shipping_fee' => 0,
            'tax_total' => 0,
            'grand_total' => 0,
            'points_used' => 0,
            'points_earned' => 0,
            'coupon_code' => null,
            'placed_at' => now(),
            'paid_at' => null,
            'cancelled_at' => null,
            'billing_snapshot_json' => null,
            'shipping_snapshot_json' => null,
            'note_customer' => fake()->optional(0.15)->sentence(),
            'note_admin' => fake()->optional(0.10)->sentence(),
        ];
    }
}
