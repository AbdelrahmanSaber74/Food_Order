<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'food'             => fake()->word(),
            'price'            => fake()->randomFloat(2, 10, 200),
            'qty'              => fake()->numberBetween(1, 5),
            'total'            => fake()->randomFloat(2, 20, 500),
            'order_date'       => now(),
            'status'           => OrderStatus::Pending->value,
            'customer_name'    => fake()->name(),
            'customer_contact' => fake()->phoneNumber(),
            'customer_email'   => fake()->safeEmail(),
            'customer_address' => fake()->address(),
            'delivery_fee'     => 10.00,
            'coupon_discount'  => 0,
        ];
    }
}
