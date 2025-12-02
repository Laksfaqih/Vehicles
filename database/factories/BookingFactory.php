<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('now', '+30 days');
        $endDate = fake()->dateTimeBetween($startDate, '+60 days');
        $bookingNumber = 'BK-' . now()->format('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT);

        return [
            'booking_number' => $bookingNumber,
            'vehicle_id' => Vehicle::factory(),
            'driver_id' => Driver::factory(),
            'admin_id' => User::factory()->create(['role' => 'admin']),
            'destination' => fake()->city() . ' Mining Site',
            'purpose' => fake()->sentence(),
            'start_datetime' => $startDate,
            'end_datetime' => $endDate,
            'status' => 'pending',
            'current_approval_level' => 0,
            'required_approval_levels' => 2,
        ];
    }

    /**
     * Indicate that the booking is pending
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'current_approval_level' => 0,
        ]);
    }

    /**
     * Indicate that the booking is in approval process
     */
    public function inApproval(int $level = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'current_approval_level' => $level,
        ]);
    }

    /**
     * Indicate that the booking is approved
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'current_approval_level' => 2,
        ]);
    }

    /**
     * Indicate that the booking is rejected
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    /**
     * Indicate that the booking is in progress
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'start_datetime' => now()->subDays(1),
            'end_datetime' => now()->addDays(5),
        ]);
    }

    /**
     * Indicate that the booking is completed
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'start_datetime' => now()->subDays(10),
            'end_datetime' => now()->subDays(5),
        ]);
    }
}
