<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Fabrics\Aop;

class FabricsCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_aop_crud_flow(): void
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
        $this->get(route('fabrics.aops.index'))
            ->assertStatus(200)
            ->assertSee('AOPs');

        // Create form
        $this->get(route('fabrics.aops.create'))
            ->assertStatus(200)
            ->assertSee('Add New AOP');

        // Store
        $payload = [
            'name' => 'Test AOP',
            'description' => 'Test description',
            'is_active' => 1,
        ];
        $this->post(route('fabrics.aops.store'), $payload)
            ->assertRedirect(route('fabrics.aops.index'));
        $this->assertDatabaseHas('aops', ['name' => 'Test AOP']);

        $aop = Aop::where('name', 'Test AOP')->first();

        // Show
        $this->get(route('fabrics.aops.show', $aop))
            ->assertStatus(200)
            ->assertSee('AOP Details')
            ->assertSee('Test AOP');

        // Edit form
        $this->get(route('fabrics.aops.edit', $aop))
            ->assertStatus(200)
            ->assertSee('Edit AOP');

        // Update
        $updatePayload = [
            'name' => 'Updated AOP',
            'description' => 'Updated description',
            'is_active' => 0,
        ];
        $this->put(route('fabrics.aops.update', $aop), $updatePayload)
            ->assertRedirect(route('fabrics.aops.index'));
        $this->assertDatabaseHas('aops', ['name' => 'Updated AOP', 'is_active' => 0]);

        // Delete
        $this->delete(route('fabrics.aops.destroy', $aop))
            ->assertRedirect(route('fabrics.aops.index'));
        $this->assertDatabaseMissing('aops', ['name' => 'Updated AOP']);
    }
}
