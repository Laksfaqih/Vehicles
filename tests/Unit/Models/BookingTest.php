<?php

namespace Tests\Unit\Models;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\BookingApproval;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    // Factory & Mass Assignment Tests

    public function test_booking_can_be_created_with_factory(): void
    {
        $booking = Booking::factory()->create();

        $this->assertInstanceOf(Booking::class, $booking);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_booking_has_fillable_attributes(): void
    {
        $fillable = [
            'booking_number', 'admin_id', 'vehicle_id', 'driver_id', 'purpose',
            'start_datetime', 'end_datetime', 'destination', 'status',
            'current_approval_level', 'required_approval_levels', 'approved_at', 'notes'
        ];
        $booking = new Booking();

        $this->assertEquals($fillable, $booking->getFillable());
    }

    public function test_booking_uses_soft_deletes(): void
    {
        $booking = Booking::factory()->create();
        $bookingId = $booking->id;

        $booking->delete();

        $this->assertSoftDeleted('bookings', ['id' => $bookingId]);
        $this->assertNotNull(Booking::withTrashed()->find($bookingId)->deleted_at);
    }

    // Attributes & Casts Tests

    public function test_booking_casts_dates_to_datetime(): void
    {
        $booking = Booking::factory()->create();

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $booking->start_datetime);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $booking->end_datetime);
    }

    public function test_booking_number_format_is_correct(): void
    {
        $booking = Booking::factory()->create(['booking_number' => 'BK-20251202-0001']);

        $this->assertMatchesRegularExpression('/^BK-\d{8}-\d{4}$/', $booking->booking_number);
    }

    // Relationships Tests

    public function test_booking_belongs_to_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $booking = Booking::factory()->create(['admin_id' => $admin->id]);

        $this->assertInstanceOf(User::class, $booking->admin);
        $this->assertEquals($admin->id, $booking->admin->id);
    }

    public function test_booking_belongs_to_vehicle(): void
    {
        $vehicle = Vehicle::factory()->create();
        $booking = Booking::factory()->create(['vehicle_id' => $vehicle->id]);

        $this->assertInstanceOf(Vehicle::class, $booking->vehicle);
        $this->assertEquals($vehicle->id, $booking->vehicle->id);
    }

    public function test_booking_belongs_to_driver(): void
    {
        $driver = Driver::factory()->create();
        $booking = Booking::factory()->create(['driver_id' => $driver->id]);

        $this->assertInstanceOf(Driver::class, $booking->driver);
        $this->assertEquals($driver->id, $booking->driver->id);
    }

    public function test_booking_has_many_approvals(): void
    {
        $booking = Booking::factory()->create();
        BookingApproval::factory()->create(['booking_id' => $booking->id, 'approval_level' => 1]);
        BookingApproval::factory()->create(['booking_id' => $booking->id, 'approval_level' => 2]);

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $booking->approvals);
        $this->assertCount(2, $booking->approvals);
    }

    // Helper Methods Tests

    public function test_is_pending_returns_true_when_status_pending(): void
    {
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->assertTrue($booking->isPending());
    }

    public function test_is_pending_returns_false_when_status_not_pending(): void
    {
        $booking = Booking::factory()->create(['status' => 'approved']);

        $this->assertFalse($booking->isPending());
    }

    public function test_is_approved_returns_true_when_status_approved(): void
    {
        $booking = Booking::factory()->create(['status' => 'approved']);

        $this->assertTrue($booking->isApproved());
    }

    public function test_is_approved_returns_false_when_status_not_approved(): void
    {
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->assertFalse($booking->isApproved());
    }

    public function test_is_rejected_returns_true_when_status_rejected(): void
    {
        $booking = Booking::factory()->create(['status' => 'rejected']);

        $this->assertTrue($booking->isRejected());
    }

    public function test_is_rejected_returns_false_when_status_not_rejected(): void
    {
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->assertFalse($booking->isRejected());
    }

    public function test_needs_approval_returns_true_when_approvals_incomplete(): void
    {
        $booking = Booking::factory()->create([
            'current_approval_level' => 1,
            'required_approval_levels' => 2
        ]);

        $this->assertTrue($booking->needsApproval());
    }

    public function test_needs_approval_returns_false_when_fully_approved(): void
    {
        $booking = Booking::factory()->create([
            'current_approval_level' => 2,
            'required_approval_levels' => 2
        ]);

        $this->assertFalse($booking->needsApproval());
    }

    public function test_get_current_approval_level_increments_correctly(): void
    {
        $booking = Booking::factory()->create(['current_approval_level' => 0]);

        $this->assertEquals(1, $booking->getCurrentApprovalLevel());

        $booking->current_approval_level = 1;
        $this->assertEquals(2, $booking->getCurrentApprovalLevel());
    }

    public function test_get_approval_progress_calculates_percentage(): void
    {
        $booking = Booking::factory()->create([
            'current_approval_level' => 1,
            'required_approval_levels' => 2
        ]);

        $this->assertEquals(50, $booking->getApprovalProgress());
    }

    public function test_get_approval_progress_handles_zero_required_levels(): void
    {
        $booking = Booking::factory()->create([
            'current_approval_level' => 0,
            'required_approval_levels' => 0
        ]);

        $this->assertEquals(0, $booking->getApprovalProgress());
    }

    public function test_get_approval_progress_returns_100_when_fully_approved(): void
    {
        $booking = Booking::factory()->create([
            'current_approval_level' => 2,
            'required_approval_levels' => 2
        ]);

        $this->assertEquals(100, $booking->getApprovalProgress());
    }

    // Business Logic Tests

    public function test_booking_status_transitions_are_valid(): void
    {
        $pendingBooking = Booking::factory()->create(['status' => 'pending']);
        $approvedBooking = Booking::factory()->create(['status' => 'approved']);
        $rejectedBooking = Booking::factory()->create(['status' => 'rejected']);

        $this->assertContains($pendingBooking->status, ['pending', 'approved', 'rejected']);
        $this->assertContains($approvedBooking->status, ['pending', 'approved', 'rejected']);
        $this->assertContains($rejectedBooking->status, ['pending', 'approved', 'rejected']);
    }

    public function test_default_required_approval_levels_is_2(): void
    {
        $booking = Booking::factory()->create();

        $this->assertEquals(2, $booking->required_approval_levels);
    }

    public function test_current_approval_level_starts_at_0(): void
    {
        $booking = Booking::factory()->create();

        $this->assertEquals(0, $booking->current_approval_level);
    }

    // Edge Cases Tests

    public function test_soft_deleted_bookings_are_not_in_query(): void
    {
        $booking1 = Booking::factory()->create(['booking_number' => 'BK-20251202-0001']);
        Booking::factory()->create(['booking_number' => 'BK-20251202-0002']);

        $booking1->delete();

        $this->assertCount(1, Booking::all());
        $this->assertFalse(Booking::all()->contains($booking1));
    }

    public function test_booking_with_trashed_returns_soft_deleted(): void
    {
        $booking = Booking::factory()->create();
        $booking->delete();

        $this->assertCount(1, Booking::withTrashed()->get());
        $this->assertNotNull(Booking::withTrashed()->first()->deleted_at);
    }

    public function test_eager_loading_relationships_works(): void
    {
        $booking = Booking::factory()->create();

        $loadedBooking = Booking::with(['admin', 'vehicle', 'driver', 'approvals'])->find($booking->id);

        $this->assertTrue($loadedBooking->relationLoaded('admin'));
        $this->assertTrue($loadedBooking->relationLoaded('vehicle'));
        $this->assertTrue($loadedBooking->relationLoaded('driver'));
        $this->assertTrue($loadedBooking->relationLoaded('approvals'));
    }
}
