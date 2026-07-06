<?php

namespace Tests\Feature\Middleware;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnsureUserIsStaffTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that unauthenticated users are denied access with 403.
     *
     * **Validates: Requirements 2.2**
     */
    public function test_unauthenticated_user_receives_403(): void
    {
        $response = $this->get('/test-staff-route');

        $response->assertStatus(403);
        $response->assertSee('Access denied. Staff privileges required.');
    }

    /**
     * Test that authenticated staff users can access the route.
     *
     * **Validates: Requirements 2.2**
     */
    public function test_staff_user_can_access_route(): void
    {
        $user = User::factory()->create([
            'role' => 'staff',
        ]);

        $response = $this->actingAs($user)->get('/test-staff-route');

        $response->assertStatus(200);
    }

    /**
     * Test that authenticated admin users can access the route.
     * Admin should have staff privileges since staff middleware allows both admin and staff.
     *
     * **Validates: Requirements 2.2**
     */
    public function test_admin_user_can_access_route(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get('/test-staff-route');

        $response->assertStatus(200);
    }

    /**
     * Set up test routes for middleware testing.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Register a test route with the staff middleware
        $this->app['router']->get('/test-staff-route', function () {
            return response('Staff access granted', 200);
        })->middleware(['web', 'staff']);
    }
}
