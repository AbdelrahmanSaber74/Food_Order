<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code'        => strtoupper(fake()->unique()->lexify('???###')),
            'type'        => fake()->randomElement(['percentage', 'fixed']),
            'value'       => fake()->randomFloat(2, 5, 50),
            'expiry_date' => now()->addDays(30),
            'limit'       => 100,
            'used'        => 0,
            'active'      => 'Yes',
        ];
    }
}
