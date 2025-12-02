<?php

namespace Tests\Unit\Models;

use App\Models\BookingApproval;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApprovalTest extends TestCase
{
    use RefreshDatabase;

    // Factory & Mass Assignment Tests

    public function test_booking_approval_can_be_created_with_factory(): void
    {
        $approval = BookingApproval::factory()->create();

        $this->assertInstanceOf(BookingApproval::class, $approval);
        $this->assertDatabaseHas('booking_approvals', ['id' => $approval->id]);
    }

    public function test_booking_approval_has_fillable_attributes(): void
    {
        $fillable = ['booking_id', 'approver_id', 'approval_level', 'status', 'notes', 'approved_at'];
        $approval = new BookingApproval();

        $this->assertEquals($fillable, $approval->getFillable());
    }

    // Attributes & Casts Tests

    public function test_booking_approval_casts_approved_at_to_datetime(): void
    {
        $approval = BookingApproval::factory()->approved()->create();

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $approval->approved_at);
    }

    public function test_booking_approval_casts_approval_level_to_integer(): void
    {
        $approval = BookingApproval::factory()->create(['approval_level' => '1']);

        $this->assertIsInt($approval->approval_level);
        $this->assertEquals(1, $approval->approval_level);
    }

    // Relationships Tests

    public function test_booking_approval_belongs_to_booking(): void
    {
        $booking = Booking::factory()->create();
        $approval = BookingApproval::factory()->create(['booking_id' => $booking->id]);

        $this->assertInstanceOf(Booking::class, $approval->booking);
        $this->assertEquals($booking->id, $approval->booking->id);
    }

    public function test_booking_approval_belongs_to_approver(): void
    {
        $approver = User::factory()->create(['role' => 'approver']);
        $approval = BookingApproval::factory()->create(['approver_id' => $approver->id]);

        $this->assertInstanceOf(User::class, $approval->approver);
        $this->assertEquals($approver->id, $approval->approver->id);
    }

    // Helper Methods Tests

    public function test_is_pending_returns_true_for_pending_approval(): void
    {
        $approval = BookingApproval::factory()->pending()->create();

        $this->assertTrue($approval->isPending());
    }

    public function test_is_pending_returns_false_for_approved_approval(): void
    {
        $approval = BookingApproval::factory()->approved()->create();

        $this->assertFalse($approval->isPending());
    }

    public function test_is_approved_returns_true_for_approved_approval(): void
    {
        $approval = BookingApproval::factory()->approved()->create();

        $this->assertTrue($approval->isApproved());
    }

    public function test_is_approved_returns_false_for_pending_approval(): void
    {
        $approval = BookingApproval::factory()->pending()->create();

        $this->assertFalse($approval->isApproved());
    }

    public function test_is_rejected_returns_true_for_rejected_approval(): void
    {
        $approval = BookingApproval::factory()->rejected()->create();

        $this->assertTrue($approval->isRejected());
    }

    public function test_is_rejected_returns_false_for_pending_approval(): void
    {
        $approval = BookingApproval::factory()->pending()->create();

        $this->assertFalse($approval->isRejected());
    }

    // Business Logic Tests

    public function test_approval_level_1_and_2_are_created_correctly(): void
    {
        $booking = Booking::factory()->create();
        $approvalLevel1 = BookingApproval::factory()->create([
            'booking_id' => $booking->id,
            'approval_level' => 1
        ]);
        $approvalLevel2 = BookingApproval::factory()->create([
            'booking_id' => $booking->id,
            'approval_level' => 2
        ]);

        $this->assertEquals(1, $approvalLevel1->approval_level);
        $this->assertEquals(2, $approvalLevel2->approval_level);
    }

    public function test_pending_approval_has_null_approved_at(): void
    {
        $approval = BookingApproval::factory()->pending()->create();

        $this->assertNull($approval->approved_at);
    }

    public function test_approved_approval_has_approved_at_timestamp(): void
    {
        $approval = BookingApproval::factory()->approved()->create();

        $this->assertNotNull($approval->approved_at);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $approval->approved_at);
    }

    // Factory States Tests

    public function test_factory_pending_state_works(): void
    {
        $approval = BookingApproval::factory()->pending()->create();

        $this->assertEquals('pending', $approval->status);
        $this->assertNull($approval->approved_at);
    }

    public function test_factory_approved_state_works(): void
    {
        $approval = BookingApproval::factory()->approved()->create();

        $this->assertEquals('approved', $approval->status);
        $this->assertNotNull($approval->approved_at);
    }

    public function test_factory_rejected_state_works(): void
    {
        $approval = BookingApproval::factory()->rejected()->create();

        $this->assertEquals('rejected', $approval->status);
        $this->assertNotNull($approval->approved_at);
        $this->assertNotNull($approval->notes);
    }

    public function test_factory_for_level_state_works(): void
    {
        $approval1 = BookingApproval::factory()->forLevel(1)->create();
        $approval2 = BookingApproval::factory()->forLevel(2)->create();

        $this->assertEquals(1, $approval1->approval_level);
        $this->assertEquals(2, $approval2->approval_level);
    }

    // Edge Cases Tests

    public function test_multiple_approvals_for_same_booking_different_levels(): void
    {
        $booking = Booking::factory()->create();
        $approval1 = BookingApproval::factory()->create([
            'booking_id' => $booking->id,
            'approval_level' => 1
        ]);
        $approval2 = BookingApproval::factory()->create([
            'booking_id' => $booking->id,
            'approval_level' => 2
        ]);

        $this->assertEquals($booking->id, $approval1->booking_id);
        $this->assertEquals($booking->id, $approval2->booking_id);
        $this->assertNotEquals($approval1->approval_level, $approval2->approval_level);
    }

    public function test_approval_notes_can_be_nullable(): void
    {
        $approval = BookingApproval::factory()->create(['notes' => null]);

        $this->assertNull($approval->notes);
    }

    public function test_approval_notes_can_contain_text(): void
    {
        $notes = 'Approved - all requirements met';
        $approval = BookingApproval::factory()->create(['notes' => $notes]);

        $this->assertEquals($notes, $approval->notes);
    }
}
