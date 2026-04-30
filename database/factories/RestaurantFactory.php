<?php

namespace Database\Factories;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Restaurant>
 */
class RestaurantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => fake()->company(),
            'description' => fake()->sentence(),
            'address'     => fake()->address(),
            'status'      => 'open',
            'active'      => 'Yes',
        ];
    }
}
