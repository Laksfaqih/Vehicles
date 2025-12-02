<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test dashboard displays correct statistics for admin.
     */
    public function test_admin_dashboard_displays_correct_statistics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create known test data
        $vehicles = Vehicle::factory()->count(5)->create();
        $drivers = Driver::factory()->count(3)->create();
        
        $pendingBookings = Booking::factory()->count(2)->create(['status' => 'pending']);
        $approvedBookings = Booking::factory()->count(3)->create(['status' => 'approved']);
        $rejectedBookings = Booking::factory()->count(1)->create(['status' => 'rejected']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $stats = $response->viewData('stats');
        
        // Verify counts are at least what we created
        $this->assertGreaterThanOrEqual(5, $stats['total_vehicles']);
        $this->assertGreaterThanOrEqual(3, $stats['total_drivers']);
        $this->assertGreaterThanOrEqual(6, $stats['total_bookings']);
        $this->assertGreaterThanOrEqual(2, $stats['pending_bookings']);
        $this->assertGreaterThanOrEqual(3, $stats['approved_bookings']);
        $this->assertGreaterThanOrEqual(1, $stats['rejected_bookings']);
        
        // Verify all view data is present
        $response->assertViewHas('vehicleUsage');
        $response->assertViewHas('statusDistribution');
        $response->assertViewHas('monthlyBookings');
    }

    /**
     * Test that admin can access dashboard with charts.
     */
    public function test_admin_can_access_dashboard_with_statistics(): void
    {
        // Create admin user
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create some test data
        Vehicle::factory()->count(5)->create();
        Driver::factory()->count(3)->create();
        Booking::factory()->count(10)->create();

        // Act as admin and access dashboard
        $response = $this->actingAs($admin)->get(route('dashboard'));

        // Assert successful response
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        
        // Assert that stats are passed to view
        $response->assertViewHas('stats');
        $response->assertViewHas('vehicleUsage');
        $response->assertViewHas('statusDistribution');
        $response->assertViewHas('monthlyBookings');
        $response->assertViewHas('recentBookings');
        $response->assertViewHas('vehicleTypes');
        $response->assertViewHas('vehicleOwnership');

        // Assert dashboard contains key elements
        $response->assertSee('Total Vehicles');
        $response->assertSee('Total Drivers');
        $response->assertSee('Total Bookings');
        $response->assertSee('Vehicle Usage Statistics');
        $response->assertSee('Booking Status Distribution');
    }

    /**
     * Test that approver can access dashboard.
     */
    public function test_approver_can_access_dashboard_with_pending_approvals(): void
    {
        // Create approver user
        $approver = User::factory()->create([
            'role' => 'approver',
            'is_active' => true,
        ]);

        // Act as approver and access dashboard
        $response = $this->actingAs($approver)->get(route('dashboard'));

        // Assert successful response
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        
        // Assert that approver-specific data is passed to view
        $response->assertViewHas('stats');
        $response->assertViewHas('pendingApprovals');
        $response->assertViewHas('recentApprovals');

        // Assert dashboard contains key elements
        $response->assertSee('Pending Approvals');
        $response->assertSee('Approved');
        $response->assertSee('Rejected');
    }

    /**
     * Test that unauthenticated users are redirected to login.
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }
}
