<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bill>
 */
class BillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'category' => $this->faker->word(),
            'value_to_pay' => $this->faker->randomFloat(2, 10, 1000), // Generates a value like 123.45
            'expiration_date' => $this->faker->date(),
            'is_paid' => $this->faker->boolean(20), // 20% chance of being paid
            'notes' => $this->faker->sentence(),
        ];
    }
}
