<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\DailyWork;
use App\Models\OrderMaster;

class DailyWorkCrudTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $order;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'is_active' => true
        ]);

        // Create a test order
        $this->order = OrderMaster::create([
            'style_number_name' => 'TEST-ORDER-001',
            'buyer_id' => 1,
            'season' => 'Spring 2026',
            'order_date' => now(),
            'delivery_date' => now()->addDays(30),
            'quantity' => 1000,
            'unit_price' => 25.50,
            'total_amount' => 25500,
            'status' => 'active'
        ]);
    }

    /** @test */
    public function user_can_view_daily_work_index()
    {
        $this->actingAs($this->user);
        
        $response = $this->get(route('daily-work.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('daily-work.index');
        $response->assertSee('Daily Work List');
    }

    /** @test */
    public function user_can_create_daily_work()
    {
        $this->actingAs($this->user);
        
        $workData = [
            'user_id' => $this->user->id,
            'order_id' => $this->order->id,
            'work_date' => today()->format('Y-m-d'),
            'start_time' => '09:00',
            'description' => 'Testing work entry creation via automated test'
        ];

        $response = $this->postJson(route('daily-work.store'), $workData);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('daily_works', [
            'user_id' => $this->user->id,
            'order_id' => $this->order->id,
            'description' => 'Testing work entry creation via automated test',
            'status' => 'working'
        ]);
    }

    /** @test */
    public function user_can_update_daily_work()
    {
        $this->actingAs($this->user);
        
        // Create a work entry first
        $work = DailyWork::create([
            'user_id' => $this->user->id,
            'order_id' => $this->order->id,
            'work_date' => today(),
            'start_time' => now(),
            'description' => 'Original description',
            'status' => 'working'
        ]);

        $updateData = [
            'order_id' => $this->order->id,
            'work_date' => today()->format('Y-m-d'),
            'start_time' => '10:00',
            'description' => 'Updated description via automated test'
        ];

        $response = $this->putJson(route('daily-work.update', $work), $updateData);
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('daily_works', [
            'id' => $work->id,
            'description' => 'Updated description via automated test'
        ]);
    }

    /** @test */
    public function user_can_finish_daily_work()
    {
        $this->actingAs($this->user);
        
        // Create a work entry
        $work = DailyWork::create([
            'user_id' => $this->user->id,
            'order_id' => $this->order->id,
            'work_date' => today(),
            'start_time' => now()->subHours(2),
            'description' => 'Work to be finished',
            'status' => 'working'
        ]);

        $response = $this->postJson(route('daily-work.finish', $work));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $work->refresh();
        $this->assertEquals('completed', $work->status);
        $this->assertNotNull($work->end_time);
        $this->assertNotNull($work->total_minutes);
    }

    /** @test */
    public function user_can_delete_daily_work()
    {
        $this->actingAs($this->user);
        
        // Create a work entry
        $work = DailyWork::create([
            'user_id' => $this->user->id,
            'order_id' => $this->order->id,
            'work_date' => today(),
            'start_time' => now(),
            'description' => 'Work to be deleted',
            'status' => 'working'
        ]);

        $response = $this->deleteJson(route('daily-work.destroy', $work));
        
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseMissing('daily_works', [
            'id' => $work->id
        ]);
    }

    /** @test */
    public function validation_rules_work_correctly()
    {
        $this->actingAs($this->user);
        
        // Test with invalid data
        $invalidData = [
            'user_id' => $this->user->id,
            'order_id' => '', // Missing order
            'work_date' => 'invalid-date',
            'start_time' => 'invalid-time',
            'description' => 'Short' // Too short
        ];

        $response = $this->postJson(route('daily-work.store'), $invalidData);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['order_id', 'work_date', 'start_time', 'description']);
    }
}