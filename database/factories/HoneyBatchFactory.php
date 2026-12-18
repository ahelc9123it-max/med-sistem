<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HoneyBatchFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'batch_code' => fake()->regexify('[A-Za-z0-9]{40}'),
            'honey_type' => fake()->regexify('[A-Za-z0-9]{100}'),
            'apiary_location' => fake()->regexify('[A-Za-z0-9]{150}'),
            'harvested_at' => fake()->date(),
            'quantity_kg' => fake()->randomFloat(2, 0, 999999.99),
            'status' => fake()->regexify('[A-Za-z0-9]{30}'),
        ];
    }
}
