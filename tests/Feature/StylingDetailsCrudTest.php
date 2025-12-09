<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\StylingDetails\Embellishment;

class StylingDetailsCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_embellishment_crud_flow(): void
    {
        $user = User::query()->create([
            'emp_id' => 'TST001',
            'full_name' => 'Test User',
            'address' => 'Test Address',
            'phone' => '0000000000',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $this->actingAs($user);

        // Index
        $this->get(route('stylingdetails.embellishments.index'))
            ->assertStatus(200)
            ->assertSee('Embellishments');

        // Create form
        $this->get(route('stylingdetails.embellishments.create'))
            ->assertStatus(200)
            ->assertSee('Add New Embellishment');

        // Store
        $payload = [
            'name' => 'Test Embellishment',
            'description' => 'Test description',
            'is_active' => 1,
        ];
        $this->post(route('stylingdetails.embellishments.store'), $payload)
            ->assertRedirect(route('stylingdetails.embellishments.index'));
        $this->assertDatabaseHas('embellishments', ['name' => 'Test Embellishment']);

        $embellishment = Embellishment::where('name', 'Test Embellishment')->first();

        // Show
        $this->get(route('stylingdetails.embellishments.show', $embellishment))
            ->assertStatus(200)
            ->assertSee('Embellishment Details')
            ->assertSee('Test Embellishment');

        // Edit form
        $this->get(route('stylingdetails.embellishments.edit', $embellishment))
            ->assertStatus(200)
            ->assertSee('Edit Embellishment');

        // Update
        $updatePayload = [
            'name' => 'Updated Embellishment',
            'description' => 'Updated description',
            'is_active' => 0,
        ];
        $this->put(route('stylingdetails.embellishments.update', $embellishment), $updatePayload)
            ->assertRedirect(route('stylingdetails.embellishments.index'));
        $this->assertDatabaseHas('embellishments', ['name' => 'Updated Embellishment', 'is_active' => 0]);

        // Delete
        $this->delete(route('stylingdetails.embellishments.destroy', $embellishment))
            ->assertRedirect(route('stylingdetails.embellishments.index'));
        $this->assertDatabaseMissing('embellishments', ['name' => 'Updated Embellishment']);
    }
}
