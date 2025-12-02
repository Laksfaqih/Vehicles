<?php

namespace Tests;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create an admin user for testing
     */
    protected function createAdminUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'admin',
        ], $attributes));
    }

    /**
     * Create an approver user for testing
     */
    protected function createApproverUser(int $level = 1, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'approver',
            'approval_level' => $level,
        ], $attributes));
    }

    /**
     * Create a test vehicle
     */
    protected function createTestVehicle(array $attributes = []): Vehicle
    {
        return Vehicle::factory()->create($attributes);
    }

    /**
     * Create a test driver
     */
    protected function createTestDriver(array $attributes = []): Driver
    {
        return Driver::factory()->create($attributes);
    }

    /**
     * Create a test booking
     */
    protected function createTestBooking(array $attributes = []): Booking
    {
        return Booking::factory()->create($attributes);
    }
}
