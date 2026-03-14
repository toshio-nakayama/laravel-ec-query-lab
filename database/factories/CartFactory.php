<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cart>
 */
class CartFactory extends Factory
{
    /**
     * カートヘッダを生成する。
     */
    public function definition(): array
    {
        $isGuest = fake()->boolean(15);

        return [
            'user_id' => $isGuest ? null : User::query()->inRandomOrder()->value('id'),
            'guest_token' => $isGuest ? (string) Str::uuid() : null,
            'status' => fake()->randomElement(['active', 'active', 'abandoned']),
            'locked_at' => null,
        ];
    }
}
