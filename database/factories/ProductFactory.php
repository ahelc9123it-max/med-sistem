<?php

namespace Database\Factories;

use App\Models\HoneyBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'honey_batch_id' => HoneyBatch::factory(),
            'name' => fake()->name(),
            'weight_grams' => fake()->randomNumber(),
            'price' => fake()->randomFloat(2, 0, 99999999.99),
            'stock_quantity' => fake()->randomNumber(),
            'is_active' => fake()->boolean(),
        ];
    }
}
