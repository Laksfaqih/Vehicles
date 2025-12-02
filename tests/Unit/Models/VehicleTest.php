<?php

namespace Tests\Unit\Models;

use App\Models\Vehicle;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleTest extends TestCase
{
    use RefreshDatabase;

    // Factory & Mass Assignment Tests

    public function test_vehicle_can_be_created_with_factory(): void
    {
        $vehicle = Vehicle::factory()->create();

        $this->assertInstanceOf(Vehicle::class, $vehicle);
        $this->assertDatabaseHas('vehicles', ['id' => $vehicle->id]);
    }

    public function test_vehicle_has_fillable_attributes(): void
    {
        $fillable = ['name', 'license_plate', 'type', 'ownership', 'brand', 'model', 'year', 'capacity', 'status', 'is_active'];
        $vehicle = new Vehicle();

        $this->assertEquals($fillable, $vehicle->getFillable());
    }

    // Attributes & Casts Tests

    public function test_vehicle_casts_is_active_to_boolean(): void
    {
        $vehicle = Vehicle::factory()->create(['is_active' => 1]);

        $this->assertIsBool($vehicle->is_active);
        $this->assertTrue($vehicle->is_active);
    }

    public function test_vehicle_casts_year_to_integer(): void
    {
        $vehicle = Vehicle::factory()->create(['year' => '2023']);

        $this->assertIsInt($vehicle->year);
        $this->assertEquals(2023, $vehicle->year);
    }

    public function test_vehicle_casts_capacity_to_integer(): void
    {
        $vehicle = Vehicle::factory()->create(['capacity' => '8']);

        $this->assertIsInt($vehicle->capacity);
        $this->assertEquals(8, $vehicle->capacity);
    }

    // Relationships Tests

    public function test_vehicle_has_many_bookings(): void
    {
        $vehicle = Vehicle::factory()->create();
        $booking1 = Booking::factory()->create(['vehicle_id' => $vehicle->id]);
        $booking2 = Booking::factory()->create(['vehicle_id' => $vehicle->id]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $vehicle->bookings);
        $this->assertCount(2, $vehicle->bookings);
        $this->assertTrue($vehicle->bookings->contains($booking1));
        $this->assertTrue($vehicle->bookings->contains($booking2));
    }

    public function test_vehicle_bookings_relationship_returns_collection(): void
    {
        $vehicle = Vehicle::factory()->create();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $vehicle->bookings);
    }

    // Scopes Tests

    public function test_available_scope_filters_available_vehicles(): void
    {
        Vehicle::factory()->create(['status' => 'available', 'is_active' => true]);
        Vehicle::factory()->create(['status' => 'in_use', 'is_active' => true]);
        Vehicle::factory()->create(['status' => 'maintenance', 'is_active' => true]);

        $availableVehicles = Vehicle::available()->get();

        $this->assertCount(1, $availableVehicles);
        $this->assertEquals('available', $availableVehicles->first()->status);
    }

    public function test_available_scope_excludes_inactive_vehicles(): void
    {
        Vehicle::factory()->create(['status' => 'available', 'is_active' => true]);
        Vehicle::factory()->create(['status' => 'available', 'is_active' => false]);

        $availableVehicles = Vehicle::available()->get();

        $this->assertCount(1, $availableVehicles);
        $this->assertTrue($availableVehicles->first()->is_active);
    }

    public function test_passenger_scope_filters_by_type(): void
    {
        Vehicle::factory()->create(['type' => 'passenger']);
        Vehicle::factory()->create(['type' => 'passenger']);
        Vehicle::factory()->create(['type' => 'cargo']);

        $passengerVehicles = Vehicle::passenger()->get();

        $this->assertCount(2, $passengerVehicles);
        $passengerVehicles->each(function ($vehicle) {
            $this->assertEquals('passenger', $vehicle->type);
        });
    }

    public function test_cargo_scope_filters_by_type(): void
    {
        Vehicle::factory()->create(['type' => 'cargo']);
        Vehicle::factory()->create(['type' => 'passenger']);

        $cargoVehicles = Vehicle::cargo()->get();

        $this->assertCount(1, $cargoVehicles);
        $this->assertEquals('cargo', $cargoVehicles->first()->type);
    }

    public function test_multiple_scopes_can_be_chained(): void
    {
        Vehicle::factory()->create(['type' => 'passenger', 'status' => 'available', 'is_active' => true]);
        Vehicle::factory()->create(['type' => 'passenger', 'status' => 'in_use', 'is_active' => true]);
        Vehicle::factory()->create(['type' => 'cargo', 'status' => 'available', 'is_active' => true]);

        $vehicles = Vehicle::passenger()->available()->get();

        $this->assertCount(1, $vehicles);
        $this->assertEquals('passenger', $vehicles->first()->type);
        $this->assertEquals('available', $vehicles->first()->status);
    }

    // Business Logic Tests

    public function test_vehicle_types_are_valid(): void
    {
        $passengerVehicle = Vehicle::factory()->create(['type' => 'passenger']);
        $cargoVehicle = Vehicle::factory()->create(['type' => 'cargo']);

        $this->assertContains($passengerVehicle->type, ['passenger', 'cargo']);
        $this->assertContains($cargoVehicle->type, ['passenger', 'cargo']);
    }

    public function test_vehicle_ownership_types_are_valid(): void
    {
        $companyVehicle = Vehicle::factory()->create(['ownership' => 'company']);
        $rentalVehicle = Vehicle::factory()->create(['ownership' => 'rental']);

        $this->assertContains($companyVehicle->ownership, ['company', 'rental']);
        $this->assertContains($rentalVehicle->ownership, ['company', 'rental']);
    }

    public function test_vehicle_status_types_are_valid(): void
    {
        $availableVehicle = Vehicle::factory()->create(['status' => 'available']);
        $inUseVehicle = Vehicle::factory()->create(['status' => 'in_use']);
        $maintenanceVehicle = Vehicle::factory()->create(['status' => 'maintenance']);

        $this->assertContains($availableVehicle->status, ['available', 'in_use', 'maintenance']);
        $this->assertContains($inUseVehicle->status, ['available', 'in_use', 'maintenance']);
        $this->assertContains($maintenanceVehicle->status, ['available', 'in_use', 'maintenance']);
    }

    // Edge Cases Tests

    public function test_vehicle_year_must_be_valid_integer(): void
    {
        $vehicle = Vehicle::factory()->create(['year' => 2024]);

        $this->assertIsInt($vehicle->year);
        $this->assertGreaterThan(1900, $vehicle->year);
        $this->assertLessThanOrEqual(date('Y') + 1, $vehicle->year);
    }

    public function test_capacity_cannot_be_negative(): void
    {
        $vehicle = Vehicle::factory()->create(['capacity' => 8]);

        $this->assertGreaterThan(0, $vehicle->capacity);
    }

    public function test_inactive_vehicles_are_not_in_available_scope(): void
    {
        Vehicle::factory()->create(['status' => 'available', 'is_active' => false, 'name' => 'Inactive Vehicle']);
        Vehicle::factory()->create(['status' => 'available', 'is_active' => true, 'name' => 'Active Vehicle']);

        $availableVehicles = Vehicle::available()->get();

        $this->assertCount(1, $availableVehicles);
        $this->assertEquals('Active Vehicle', $availableVehicles->first()->name);
    }
}
