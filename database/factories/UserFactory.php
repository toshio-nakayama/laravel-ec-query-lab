<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * テスト用パスワードを使い回す。
     */
    protected static ?string $password;

    /**
     * 会員らしいダミーデータを返す。
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),

            'member_code' => 'C' . str_pad((string) fake()->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'phone' => fake()->numerify('090-####-####'),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
            'points_balance' => fake()->numberBetween(0, 12000),
            'total_spent_cache' => fake()->randomFloat(2, 0, 300000),
            'last_order_at' => fake()->optional(0.7)->dateTimeBetween('-6 months', 'now'),
        ];
    }

    /**
     * メール未確認状態。
     */
    public function unverified(): static
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}
