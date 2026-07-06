<?php

namespace Tests\Feature\Middleware;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnsureUserIsAdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that unauthenticated users are denied access with 403.
     */
    public function test_unauthenticated_user_receives_403(): void
    {
        $response = $this->get('/test-admin-route');

        $response->assertStatus(403);
        $response->assertSee('Access denied. Admin privileges required.');
    }

    /**
     * Test that authenticated staff (non-admin) users are denied access with 403.
     */
    public function test_staff_user_receives_403(): void
    {
        $user = User::factory()->create([
            'role' => 'staff',
        ]);

        $response = $this->actingAs($user)->get('/test-admin-route');

        $response->assertStatus(403);
        $response->assertSee('Access denied. Admin privileges required.');
    }

    /**
     * Test that authenticated admin users can access the route.
     */
    public function test_admin_user_can_access_route(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get('/test-admin-route');

        $response->assertStatus(200);
    }



    /**
     * Set up test routes for middleware testing.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Register a test route with the admin middleware
        $this->app['router']->get('/test-admin-route', function () {
            return response('Admin access granted', 200);
        })->middleware(['web', 'admin']);
    }
}
