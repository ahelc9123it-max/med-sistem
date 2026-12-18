<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => fake()->regexify('[A-Za-z0-9]{40}'),
            'status' => fake()->regexify('[A-Za-z0-9]{30}'),
            'total_amount' => fake()->randomFloat(2, 0, 99999999.99),
            'shipping_address' => fake()->text(),
            'notes' => fake()->text(),
        ];
    }
}
