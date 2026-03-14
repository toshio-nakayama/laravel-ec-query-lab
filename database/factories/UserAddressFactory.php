<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserAddress>
 */
class UserAddressFactory extends Factory
{
    /**
     * 配送先 / 請求先住所を生成する。
     */
    public function definition(): array
    {
        $prefectures = ['東京都', '神奈川県', '千葉県', '埼玉県', '愛知県', '大阪府', '京都府', '福岡県'];

        return [
            'user_id' => User::query()->inRandomOrder()->value('id'),
            'address_type' => fake()->randomElement(['shipping', 'billing']),
            'label' => fake()->randomElement(['自宅', '勤務先', '実家']),
            'recipient_name' => fake()->name(),
            'phone' => fake()->numerify('0#0-####-####'),
            'postal_code' => fake()->numerify('###-####'),
            'prefecture' => fake()->randomElement($prefectures),
            'city' => fake()->city(),
            'address_line1' => fake()->streetAddress(),
            'address_line2' => fake()->optional(0.4)->secondaryAddress(),
            'country_code' => 'JP',
            'is_default' => false,
            'is_active' => true,
            'delivery_note' => fake()->optional(0.2)->sentence(),
        ];
    }
}
