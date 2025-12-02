<?php

namespace Tests\Unit\Models;

use App\Models\Driver;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DriverTest extends TestCase
{
    use RefreshDatabase;

    // Factory & Mass Assignment Tests

    public function test_driver_can_be_created_with_factory(): void
    {
        $driver = Driver::factory()->create();

        $this->assertInstanceOf(Driver::class, $driver);
        $this->assertDatabaseHas('drivers', ['id' => $driver->id]);
    }

    public function test_driver_has_fillable_attributes(): void
    {
        $fillable = ['name', 'license_number', 'phone', 'email', 'address', 'status', 'is_active'];
        $driver = new Driver();

        $this->assertEquals($fillable, $driver->getFillable());
    }

    // Attributes & Casts Tests

    public function test_driver_casts_is_active_to_boolean(): void
    {
        $driver = Driver::factory()->create(['is_active' => 1]);

        $this->assertIsBool($driver->is_active);
        $this->assertTrue($driver->is_active);
    }

    public function test_driver_license_number_is_stored_correctly(): void
    {
        $licenseNumber = 'DL-12345-2024';
        $driver = Driver::factory()->create(['license_number' => $licenseNumber]);

        $this->assertEquals($licenseNumber, $driver->license_number);
    }

    public function test_driver_phone_is_stored_correctly(): void
    {
        $phone = '+62-812-3456-7890';
        $driver = Driver::factory()->create(['phone' => $phone]);

        $this->assertEquals($phone, $driver->phone);
    }

    // Relationships Tests

    public function test_driver_has_many_bookings(): void
    {
        $driver = Driver::factory()->create();
        $booking1 = Booking::factory()->create(['driver_id' => $driver->id]);
        $booking2 = Booking::factory()->create(['driver_id' => $driver->id]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $driver->bookings);
        $this->assertCount(2, $driver->bookings);
        $this->assertTrue($driver->bookings->contains($booking1));
        $this->assertTrue($driver->bookings->contains($booking2));
    }

    // Scopes Tests

    public function test_available_scope_filters_available_drivers(): void
    {
        Driver::factory()->create(['status' => 'available', 'is_active' => true]);
        Driver::factory()->create(['status' => 'on_duty', 'is_active' => true]);
        Driver::factory()->create(['status' => 'off_duty', 'is_active' => true]);

        $availableDrivers = Driver::available()->get();

        $this->assertCount(1, $availableDrivers);
        $this->assertEquals('available', $availableDrivers->first()->status);
    }

    public function test_available_scope_requires_is_active_true(): void
    {
        Driver::factory()->create(['status' => 'available', 'is_active' => true]);
        Driver::factory()->create(['status' => 'available', 'is_active' => false]);

        $availableDrivers = Driver::available()->get();

        $this->assertCount(1, $availableDrivers);
        $this->assertTrue($availableDrivers->first()->is_active);
    }

    public function test_available_scope_excludes_on_duty_drivers(): void
    {
        Driver::factory()->create(['status' => 'available', 'is_active' => true, 'name' => 'Available Driver']);
        Driver::factory()->create(['status' => 'on_duty', 'is_active' => true, 'name' => 'On Duty Driver']);

        $availableDrivers = Driver::available()->get();

        $this->assertCount(1, $availableDrivers);
        $this->assertEquals('Available Driver', $availableDrivers->first()->name);
    }

    // Business Logic Tests

    public function test_driver_status_types_are_valid(): void
    {
        $availableDriver = Driver::factory()->create(['status' => 'available']);
        $onDutyDriver = Driver::factory()->create(['status' => 'on_duty']);
        $offDutyDriver = Driver::factory()->create(['status' => 'off_duty']);

        $this->assertContains($availableDriver->status, ['available', 'on_duty', 'off_duty']);
        $this->assertContains($onDutyDriver->status, ['available', 'on_duty', 'off_duty']);
        $this->assertContains($offDutyDriver->status, ['available', 'on_duty', 'off_duty']);
    }

    public function test_driver_can_have_multiple_completed_bookings(): void
    {
        $driver = Driver::factory()->create();
        
        Booking::factory()->count(3)->create([
            'driver_id' => $driver->id,
            'status' => 'approved'
        ]);

        $this->assertCount(3, $driver->bookings);
        $driver->bookings->each(function ($booking) {
            $this->assertEquals('approved', $booking->status);
        });
    }

    // Edge Cases Tests

    public function test_driver_email_can_be_nullable(): void
    {
        $driver = Driver::factory()->create(['email' => null]);

        $this->assertNull($driver->email);
        $this->assertDatabaseHas('drivers', [
            'id' => $driver->id,
            'email' => null
        ]);
    }

    public function test_driver_address_can_be_nullable(): void
    {
        $driver = Driver::factory()->create(['address' => null]);

        $this->assertNull($driver->address);
        $this->assertDatabaseHas('drivers', [
            'id' => $driver->id,
            'address' => null
        ]);
    }

    public function test_inactive_drivers_are_not_in_available_scope(): void
    {
        Driver::factory()->create(['status' => 'available', 'is_active' => false, 'name' => 'Inactive Driver']);
        Driver::factory()->create(['status' => 'available', 'is_active' => true, 'name' => 'Active Driver']);

        $availableDrivers = Driver::available()->get();

        $this->assertCount(1, $availableDrivers);
        $this->assertEquals('Active Driver', $availableDrivers->first()->name);
    }
}
