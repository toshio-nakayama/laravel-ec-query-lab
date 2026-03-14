<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Stock;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderFlowSeeder extends Seeder
{
    /**
     * 注文・決済・配送・レビュー・在庫移動を一貫した形で作る。
     */
    public function run(): void
    {
        $users = User::query()->get(['id', 'name']);
        $variants = ProductVariant::query()
            ->where('status', 'active')
            ->get([
                'id',
                'product_id',
                'sku',
                'variant_name',
                'option_values_json',
                'cost_price',
                'price',
                'sale_price',
                'tax_rate_snapshot',
            ]);

        $productNames = Product::query()->pluck('name', 'id');
        $addressesByUser = UserAddress::query()->where('is_active', true)->get()->groupBy('user_id');

        if ($users->isEmpty() || $variants->isEmpty()) {
            return;
        }

        for ($i = 1; $i <= 200; $i++) {
            DB::transaction(function () use ($i, $users, $variants, $productNames, $addressesByUser) {
                $user = $users->random();
                $addresses = $addressesByUser->get($user->id, collect());

                if ($addresses->isEmpty()) {
                    return;
                }

                $shippingAddress = $addresses->firstWhere('address_type', 'shipping') ?? $addresses->first();
                $billingAddress = $addresses->firstWhere('address_type', 'billing') ?? $shippingAddress;

                $orderStatus = fake()->randomElement([
                    'pending',
                    'confirmed',
                    'confirmed',
                    'packing',
                    'packing',
                    'shipped',
                    'completed',
                    'completed',
                    'cancelled',
                ]);

                [$paymentStatus, $shipmentStatus] = $this->resolveStatuses($orderStatus);

                $placedAt = now()->subDays(fake()->numberBetween(1, 120))->subHours(fake()->numberBetween(0, 23));
                $paidAt = in_array($paymentStatus, ['paid', 'authorized'], true) ? $placedAt->copy()->addHours(fake()->numberBetween(1, 48)) : null;
                $cancelledAt = $orderStatus === 'cancelled' ? $placedAt->copy()->addHours(fake()->numberBetween(1, 24)) : null;

                $order = Order::factory()->create([
                    'order_no' => sprintf('ORD%s%06d', now()->format('ym'), $i),
                    'user_id' => $user->id,
                    'billing_address_id' => $billingAddress->id,
                    'shipping_address_id' => $shippingAddress->id,
                    'status' => $orderStatus,
                    'payment_status' => $paymentStatus,
                    'shipment_status' => $shipmentStatus,
                    'placed_at' => $placedAt,
                    'paid_at' => $paidAt,
                    'cancelled_at' => $cancelledAt,
                    'billing_snapshot_json' => $this->snapshotAddress($billingAddress),
                    'shipping_snapshot_json' => $this->snapshotAddress($shippingAddress),
                    'created_at' => $placedAt,
                    'updated_at' => $placedAt,
                ]);

                $itemCount = fake()->numberBetween(1, min(4, $variants->count()));
                $selectedVariants = $variants->shuffle()->take($itemCount);

                $itemsSubtotal = 0.0;
                $itemDiscountTotal = 0.0;
                $taxTotal = 0.0;
                $shipmentWarehouseId = null;

                foreach ($selectedVariants as $variant) {
                    $quantity = fake()->numberBetween(1, 3);
                    $listPrice = (float) $variant->price;
                    $unitPrice = (float) ($variant->sale_price ?? $variant->price);
                    $lineDiscount = max(0, ($listPrice - $unitPrice) * $quantity);
                    $lineSubtotal = $unitPrice * $quantity;
                    $lineTax = round($lineSubtotal * ((float) $variant->tax_rate_snapshot / 100), 2);

                    $orderItemId = DB::table('order_items')->insertGetId([
                        'order_id' => $order->id,
                        'product_id' => $variant->product_id,
                        'product_variant_id' => $variant->id,
                        'product_name' => $productNames[$variant->product_id] ?? 'Unknown Product',
                        'sku_snapshot' => $variant->sku,
                        'variant_name_snapshot' => $variant->variant_name,
                        'option_values_json' => json_encode($variant->option_values_json, JSON_UNESCAPED_UNICODE),
                        'list_price' => $listPrice,
                        'unit_price' => $unitPrice,
                        'quantity' => $quantity,
                        'discount_total' => $lineDiscount,
                        'tax_rate' => $variant->tax_rate_snapshot,
                        'tax_total' => $lineTax,
                        'is_reviewed' => false,
                        'created_at' => $placedAt,
                        'updated_at' => $placedAt,
                    ]);

                    $itemsSubtotal += $lineSubtotal;
                    $itemDiscountTotal += $lineDiscount;
                    $taxTotal += $lineTax;

                    // キャンセル以外は在庫を出庫させる。
                    if ($orderStatus !== 'cancelled') {
                        $stock = Stock::query()
                            ->where('product_variant_id', $variant->id)
                            ->orderByDesc(DB::raw('quantity_available - quantity_reserved'))
                            ->first();

                        if ($stock !== null) {
                            $shipmentWarehouseId ??= $stock->warehouse_id;

                            $stock->update([
                                'quantity_available' => max(0, $stock->quantity_available - $quantity),
                            ]);

                            DB::table('stock_movements')->insert([
                                'warehouse_id' => $stock->warehouse_id,
                                'product_variant_id' => $variant->id,
                                'movement_type' => 'sale',
                                'quantity_signed' => -$quantity,
                                'reference_type' => 'order',
                                'reference_id' => $order->id,
                                'unit_cost' => $variant->cost_price,
                                'note' => 'シーダーによる受注出庫',
                                'happened_at' => $placedAt,
                                'created_by' => $user->id,
                                'created_at' => $placedAt,
                                'updated_at' => $placedAt,
                            ]);
                        }
                    }

                    // 完了注文なら一定割合でレビューも作る。
                    if ($orderStatus === 'completed' && fake()->boolean(35)) {
                        $reviewedAt = $placedAt->copy()->addDays(fake()->numberBetween(3, 14));

                        Review::factory()->create([
                            'user_id' => $user->id,
                            'product_id' => $variant->product_id,
                            'product_variant_id' => $variant->id,
                            'order_item_id' => $orderItemId,
                            'rating' => fake()->randomElement([3, 4, 4, 5, 5]),
                            'status' => 'approved',
                            'is_verified_purchase' => true,
                            'approved_at' => $reviewedAt,
                            'created_at' => $reviewedAt,
                            'updated_at' => $reviewedAt,
                        ]);

                        DB::table('order_items')->where('id', $orderItemId)->update(['is_reviewed' => true]);
                    }
                }

                $orderCouponDiscount = ($itemsSubtotal >= 10000 && fake()->boolean(30)) ? 500 : 0;
                $shippingFee = $itemsSubtotal >= 8000 ? 0 : 660;
                $discountTotal = $itemDiscountTotal + $orderCouponDiscount;
                $grandTotal = max(0, $itemsSubtotal + $shippingFee + $taxTotal - $orderCouponDiscount);

                $order->update([
                    'items_subtotal' => $itemsSubtotal,
                    'discount_total' => $discountTotal,
                    'shipping_fee' => $shippingFee,
                    'tax_total' => $taxTotal,
                    'grand_total' => $grandTotal,
                    'points_used' => 0,
                    'points_earned' => (int) floor($grandTotal / 100),
                    'coupon_code' => $orderCouponDiscount > 0 ? 'WELCOME500' : null,
                ]);

                $paymentMethod = fake()->randomElement(['card', 'bank_transfer', 'wallet']);
                $gateway = match ($paymentMethod) {
                    'card' => fake()->randomElement(['stripe', 'payjp']),
                    'wallet' => 'internal',
                    default => 'offline',
                };

                DB::table('payments')->insert([
                    'order_id' => $order->id,
                    'payment_no' => sprintf('PAY%s%06d', now()->format('ym'), $i),
                    'gateway' => $gateway,
                    'transaction_id' => $gateway === 'offline' ? null : Str::upper(Str::random(20)),
                    'payment_method' => $paymentMethod,
                    'status' => $paymentStatus,
                    'amount' => $grandTotal,
                    'authorized_at' => $paymentStatus === 'authorized' ? $paidAt : null,
                    'paid_at' => $paymentStatus === 'paid' ? $paidAt : null,
                    'failed_at' => $paymentStatus === 'failed' ? $cancelledAt : null,
                    'raw_response_json' => json_encode([
                        'seeded' => true,
                        'gateway' => $gateway,
                        'status' => $paymentStatus,
                    ], JSON_UNESCAPED_UNICODE),
                    'created_at' => $placedAt,
                    'updated_at' => $placedAt,
                ]);

                if (in_array($orderStatus, ['confirmed', 'packing', 'shipped', 'completed'], true)) {
                    $shippedAt = in_array($shipmentStatus, ['shipped', 'delivered'], true) ? $placedAt->copy()->addDays(fake()->numberBetween(1, 3)) : null;
                    $deliveredAt = $shipmentStatus === 'delivered' ? $shippedAt?->copy()->addDays(fake()->numberBetween(1, 4)) : null;
                    $trackingNo = in_array($shipmentStatus, ['shipped', 'delivered'], true) ? 'TRK' . Str::upper(Str::random(12)) : null;

                    DB::table('shipments')->insert([
                        'order_id' => $order->id,
                        'warehouse_id' => $shipmentWarehouseId,
                        'shipment_no' => sprintf('SHP%s%06d', now()->format('ym'), $i),
                        'carrier' => fake()->randomElement(['yamato', 'sagawa', 'japan-post']),
                        'tracking_no' => $trackingNo,
                        'status' => $shipmentStatus,
                        'shipped_at' => $shippedAt,
                        'delivered_at' => $deliveredAt,
                        'shipping_fee' => $shippingFee,
                        'payload_json' => json_encode([
                            'seeded' => true,
                            'shipment_status' => $shipmentStatus,
                        ], JSON_UNESCAPED_UNICODE),
                        'created_at' => $placedAt,
                        'updated_at' => $placedAt,
                    ]);
                }
            });
        }

        $this->refreshCaches();
    }

    /**
     * 注文状態から決済状態・配送状態を決める。
     */
    private function resolveStatuses(string $orderStatus): array
    {
        return match ($orderStatus) {
            'pending' => ['pending', 'ready'],
            'confirmed' => ['paid', 'ready'],
            'packing' => ['paid', 'packed'],
            'shipped' => ['paid', 'shipped'],
            'completed' => ['paid', 'delivered'],
            'cancelled' => ['failed', 'cancelled'],
            default => ['pending', 'ready'],
        };
    }

    /**
     * 注文時点住所を配列化する。
     */
    private function snapshotAddress(UserAddress $address): array
    {
        return [
            'recipient_name' => $address->recipient_name,
            'phone' => $address->phone,
            'postal_code' => $address->postal_code,
            'prefecture' => $address->prefecture,
            'city' => $address->city,
            'address_line1' => $address->address_line1,
            'address_line2' => $address->address_line2,
            'country_code' => $address->country_code,
        ];
    }

    /**
     * 商品と会員のキャッシュ列を更新する。
     */
    private function refreshCaches(): void
    {
        Product::query()->update([
            'review_count_cache' => 0,
            'review_avg_cache' => 0,
            'favorite_count_cache' => 0,
        ]);

        $reviewStats = DB::table('reviews')
            ->select('product_id', DB::raw('COUNT(*) as cnt'), DB::raw('ROUND(AVG(rating), 2) as avg_rating'))
            ->where('status', 'approved')
            ->groupBy('product_id')
            ->get();

        foreach ($reviewStats as $stat) {
            Product::query()->whereKey($stat->product_id)->update([
                'review_count_cache' => $stat->cnt,
                'review_avg_cache' => $stat->avg_rating,
            ]);
        }

        $favoriteStats = DB::table('wishlists')
            ->select('product_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('product_id')
            ->get();

        foreach ($favoriteStats as $stat) {
            Product::query()->whereKey($stat->product_id)->update([
                'favorite_count_cache' => $stat->cnt,
            ]);
        }

        $userStats = DB::table('orders')
            ->select('user_id', DB::raw('SUM(grand_total) as total_spent'), DB::raw('MAX(placed_at) as last_order_at'))
            ->whereNotNull('user_id')
            ->where('status', '<>', 'cancelled')
            ->groupBy('user_id')
            ->get();

        foreach ($userStats as $stat) {
            User::query()->whereKey($stat->user_id)->update([
                'total_spent_cache' => $stat->total_spent,
                'last_order_at' => $stat->last_order_at,
            ]);
        }
    }
}
