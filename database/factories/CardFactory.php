<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Card>
 */
class CardFactory extends Factory
{
    public function definition(): array
    {
        $activationDate = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'card_number' => fake()->numerify('####################'),
            'pin' => fake()->numerify('####'),
            'activation_date' => $activationDate,
            'expiration_date' => fake()
                ->dateTimeBetween($activationDate, '+2 years')
                ->format('Y-m-d'),
            'balance' => fake()->randomFloat(2, 0, 1000),
            'user_id' => User::factory(),
        ];
    }
}
