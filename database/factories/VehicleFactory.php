<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vehicleTypes = ['passenger', 'cargo'];
        $brands = ['Toyota', 'Isuzu', 'Hino', 'Mitsubishi', 'Mercedes-Benz', 'Scania'];
        $models = ['Hilux', 'FTR', 'Ranger', 'Fuso', 'Actros', 'P-Series'];
        
        return [
            'name' => fake()->randomElement(['Vehicle', 'Truck', 'Van']) . ' ' . fake()->numberBetween(1, 100),
            'license_plate' => strtoupper(fake()->bothify('??-####-??')),
            'type' => fake()->randomElement($vehicleTypes),
            'ownership' => fake()->randomElement(['company', 'rental']),
            'brand' => fake()->randomElement($brands),
            'model' => fake()->randomElement($models),
            'year' => fake()->numberBetween(2018, 2024),
            'capacity' => fake()->randomElement([4, 6, 8, 10, 12, 20]),
            'status' => fake()->randomElement(['available', 'in_use', 'maintenance']),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the vehicle is available
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'available',
        ]);
    }

    /**
     * Indicate that the vehicle is in use
     */
    public function inUse(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_use',
        ]);
    }

    /**
     * Indicate that the vehicle is under maintenance
     */
    public function maintenance(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'maintenance',
        ]);
    }
}
