<?php

namespace Tests\Feature;

use App\Models\User;
// use Illuminate\Foundation\Testing\RefreshDatabase; // Avoid migrations here - tests are run against local DB
use Tests\TestCase;

class DashboardTotalsTest extends TestCase
{
    // Not using RefreshDatabase here so the test doesn't attempt to run migrations

    public function test_dashboard_shows_combined_totals_section()
    {
        // Get or create a user to authenticate
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'full_name' => 'Test User',
                'email' => 'test@example.com',
                'username' => 'test',
                'password' => 'password',
                'is_active' => 1
            ]);
        }

        $response = $this->actingAs($user)->get('/dashboards/index');
        $response->assertStatus(200);
        $response->assertSee('Knit / Woven — Combined Totals');
        $response->assertSee('TTL No of Style');
        $response->assertSee('TTL Order Qty');
        $response->assertSee('TTL FOB Value');
    }
}
