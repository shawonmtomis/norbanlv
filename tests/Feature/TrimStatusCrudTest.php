<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Trims\TrimStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrimStatusCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_trim_status_crud_flow(): void
    {
        $user = User::first();
        $this->actingAs($user);

        // Index
        $this->get(route('trims.trim-statuses.index'))
            ->assertStatus(200)
            ->assertSee('Trim Statuses');

        // Create Form
        $this->get(route('trims.trim-statuses.create'))
            ->assertStatus(200)
            ->assertSee('Create Trim Status');

        // Store
        $payload = [
            'name' => 'Urgent',
            'description' => 'Urgent trim requirement',
            'is_active' => 1,
        ];
        $this->post(route('trims.trim-statuses.store'), $payload)
            ->assertRedirect(route('trims.trim-statuses.index'));
        $this->assertDatabaseHas('trim_statuses', ['name' => 'Urgent']);

        $trimStatus = TrimStatus::where('name', 'Urgent')->first();

        // Show
        $this->get(route('trims.trim-statuses.show', $trimStatus))
            ->assertStatus(200)
            ->assertSee('Trim Status Details')
            ->assertSee('Urgent');

        // Edit Form
        $this->get(route('trims.trim-statuses.edit', $trimStatus))
            ->assertStatus(200)
            ->assertSee('Edit Trim Status');

        // Update
        $updatePayload = [
            'name' => 'Urgent Updated',
            'description' => 'Updated desc',
            'is_active' => 0,
        ];
        $this->put(route('trims.trim-statuses.update', $trimStatus), $updatePayload)
            ->assertRedirect(route('trims.trim-statuses.index'));
        $this->assertDatabaseHas('trim_statuses', ['name' => 'Urgent Updated', 'is_active' => 0]);

        // Delete
        $this->delete(route('trims.trim-statuses.destroy', $trimStatus))
            ->assertRedirect(route('trims.trim-statuses.index'));
        $this->assertDatabaseMissing('trim_statuses', ['name' => 'Urgent Updated']);
    }
}
