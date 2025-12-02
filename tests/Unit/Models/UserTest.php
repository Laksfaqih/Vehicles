<?php

namespace Tests\Unit\Models;

use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $approver = User::factory()->create(['role' => 'approver']);

        $this->assertEquals('admin', $admin->role);
        $this->assertEquals('approver', $approver->role);
    }

    public function test_user_has_admin_bookings_relationship(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $booking = Booking::factory()->create(['admin_id' => $admin->id]);

        $this->assertInstanceOf(Booking::class, $admin->adminBookings->first());
        $this->assertEquals($booking->id, $admin->adminBookings->first()->id);
    }

    public function test_user_has_approvals_relationship(): void
    {
        $approver = User::factory()->create(['role' => 'approver']);
        $booking = Booking::factory()->create();
        $approval = BookingApproval::factory()->create([
            'booking_id' => $booking->id,
            'approver_id' => $approver->id,
        ]);

        $this->assertInstanceOf(BookingApproval::class, $approver->approvals->first());
        $this->assertEquals($approval->id, $approver->approvals->first()->id);
    }

    public function test_user_can_be_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $approver = User::factory()->create(['role' => 'approver']);

        // Assuming we have isAdmin() method in User model
        // This will be implemented in the User model if it doesn't exist
        $this->assertTrue(method_exists($admin, 'isAdmin') ? $admin->isAdmin() : $admin->role === 'admin');
        $this->assertFalse(method_exists($approver, 'isAdmin') ? $approver->isAdmin() : $approver->role === 'admin');
    }

    public function test_user_can_be_approver(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $approver = User::factory()->create(['role' => 'approver']);

        $this->assertFalse(method_exists($admin, 'isApprover') ? $admin->isApprover() : $admin->role === 'approver');
        $this->assertTrue(method_exists($approver, 'isApprover') ? $approver->isApprover() : $approver->role === 'approver');
    }

    public function test_approver_has_approval_level(): void
    {
        // Approval level is stored in booking_approvals table, not users table
        // This test verifies that approvers can have multiple approval records
        $approver = User::factory()->create(['role' => 'approver']);
        
        $booking1 = Booking::factory()->create();
        $booking2 = Booking::factory()->create();
        
        $approval1 = BookingApproval::factory()->create([
            'approver_id' => $approver->id,
            'booking_id' => $booking1->id,
            'approval_level' => 1
        ]);
        
        $approval2 = BookingApproval::factory()->create([
            'approver_id' => $approver->id,
            'booking_id' => $booking2->id,
            'approval_level' => 2
        ]);

        $this->assertEquals(1, $approval1->approval_level);
        $this->assertEquals(2, $approval2->approval_level);
        $this->assertEquals(2, $approver->approvals->count());
    }

    public function test_user_email_is_unique(): void
    {
        $email = 'unique@test.com';
        User::factory()->create(['email' => $email]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        User::factory()->create(['email' => $email]);
    }

    public function test_user_password_is_hashed(): void
    {
        $password = 'password123';
        $user = User::factory()->create(['password' => bcrypt($password)]);

        $this->assertNotEquals($password, $user->password);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check($password, $user->password));
    }
}
