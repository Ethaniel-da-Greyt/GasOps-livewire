<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FuelRequest>
 */
class FuelRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fuel = ['Regular', 'Diesel'];
        return [

            'request_id' => fake()->numberBetween(1000, 9999),
            'requestor'  => fake()->name(),
            'fuel_type'  => fake()->randomElement($fuel)
        ];
    }
}
