<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTotalsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_combined_totals_section()
    {
        // Create a user using factory
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'is_active' => 1
        ]);

        $response = $this->actingAs($user)->get('/dashboards/index');
        $response->assertStatus(200);
        $response->assertSee('Total Assets');
        $response->assertSee('Active Assignments');
        $response->assertSee('My Tasks');
    }
}
