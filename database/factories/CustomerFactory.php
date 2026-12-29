<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone_country_code' => '57',
            'phone' => fake()->unique()->numerify('3#########'),
            'email' => fake()->safeEmail(),
            'notes' => null,
        ];
    }
}
