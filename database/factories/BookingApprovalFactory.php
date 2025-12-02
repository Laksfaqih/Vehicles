<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BookingApproval>
 */
class BookingApprovalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'approver_id' => User::factory()->create(['role' => 'approver']),
            'approval_level' => 1,
            'status' => 'pending',
            'notes' => null,
            'approved_at' => null,
        ];
    }

    /**
     * Indicate that the approval is pending
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'approved_at' => null,
            'notes' => null,
        ]);
    }

    /**
     * Indicate that the approval is approved
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_at' => now(),
            'notes' => fake()->optional()->sentence(),
        ]);
    }

    /**
     * Indicate that the approval is rejected
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'approved_at' => now(),
            'notes' => fake()->sentence(),
        ]);
    }

    /**
     * Set the approval level
     */
    public function forLevel(int $level): static
    {
        return $this->state(fn (array $attributes) => [
            'approval_level' => $level,
            'approver_id' => User::factory()->create(['role' => 'approver']),
        ]);
    }
}
