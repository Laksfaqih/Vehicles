<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that admin sees booking links in dropdown.
     */
    public function test_admin_sees_booking_quick_access_in_dropdown(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Bookings');
        $response->assertSee('Create Booking');
        $response->assertSee('Quick Access');
    }

    /**
     * Test that approver sees approval links in dropdown.
     */
    public function test_approver_sees_approval_quick_access_in_dropdown(): void
    {
        $approver = User::factory()->create(['role' => 'approver']);

        $response = $this->actingAs($approver)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Pending Approvals');
        $response->assertSee('Quick Access');
    }

    /**
     * Test that admin dropdown contains correct routes.
     */
    public function test_admin_dropdown_contains_booking_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertSee(route('admin.bookings.index'), false);
        $response->assertSee(route('admin.bookings.create'), false);
    }

    /**
     * Test that approver dropdown contains correct routes.
     */
    public function test_approver_dropdown_contains_approval_routes(): void
    {
        $approver = User::factory()->create(['role' => 'approver']);

        $response = $this->actingAs($approver)->get(route('dashboard'));

        $response->assertSee(route('approver.approvals.index'), false);
    }

    /**
     * Test that unauthenticated users cannot see navigation.
     */
    public function test_unauthenticated_user_cannot_see_navigation(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test that profile link is present for all authenticated users.
     */
    public function test_all_users_see_profile_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertSee('Profile');
        $response->assertSee(route('profile.edit'), false);
    }

    /**
     * Test that logout link is present for all authenticated users.
     */
    public function test_all_users_see_logout_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertSee('Log Out');
    }
}
