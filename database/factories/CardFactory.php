<?php

namespace Database\Factories;

use App\Models\Card;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Card>
 */
class CardFactory extends Factory
{
    public function definition(): array
    {
        return [
            // phrase dont le point final est remplacé par « ? »
            'question' => rtrim(fake()->sentence(), '.').' ?',
            'answer' => fake()->sentence(),
            // deck_id fourni par CardSeeder
        ];
    }
}
