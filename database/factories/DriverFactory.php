<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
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
            'license_number' => strtoupper(fake()->bothify('?#####-###-###')),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
            'address' => fake()->optional()->address(),
            'status' => fake()->randomElement(['available', 'on_duty', 'off_duty']),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the driver is available
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'available',
        ]);
    }

    /**
     * Indicate that the driver is on duty
     */
    public function onDuty(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'on_duty',
        ]);
    }

    /**
     * Indicate that the driver is off duty
     */
    public function offDuty(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'off_duty',
        ]);
    }
}
