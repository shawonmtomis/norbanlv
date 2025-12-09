<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\PriceAndPurchase\PriceStatus;

class PriceAndPurchaseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_price_status_crud_flow(): void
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
        $this->get(route('priceandpurchase.price-statuses.index'))
            ->assertStatus(200)
            ->assertSee('Price Statuses');

        // Create form
        $this->get(route('priceandpurchase.price-statuses.create'))
            ->assertStatus(200)
            ->assertSee('Add New Price Status');

        // Store
        $payload = [
            'name' => 'Test Price Status',
            'description' => 'Test description',
            'is_active' => 1,
        ];
        $this->post(route('priceandpurchase.price-statuses.store'), $payload)
            ->assertRedirect(route('priceandpurchase.price-statuses.index'));
        $this->assertDatabaseHas('price_statuses', ['name' => 'Test Price Status']);

        $priceStatus = PriceStatus::where('name', 'Test Price Status')->first();

        // Show
        $this->get(route('priceandpurchase.price-statuses.show', $priceStatus))
            ->assertStatus(200)
            ->assertSee('Price Status Details')
            ->assertSee('Test Price Status');

        // Edit form
        $this->get(route('priceandpurchase.price-statuses.edit', $priceStatus))
            ->assertStatus(200)
            ->assertSee('Edit Price Status');

        // Update
        $updatePayload = [
            'name' => 'Updated Price Status',
            'description' => 'Updated description',
            'is_active' => 0,
        ];
        $this->put(route('priceandpurchase.price-statuses.update', $priceStatus), $updatePayload)
            ->assertRedirect(route('priceandpurchase.price-statuses.index'));
        $this->assertDatabaseHas('price_statuses', ['name' => 'Updated Price Status', 'is_active' => 0]);

        // Delete
        $this->delete(route('priceandpurchase.price-statuses.destroy', $priceStatus))
            ->assertRedirect(route('priceandpurchase.price-statuses.index'));
        $this->assertDatabaseMissing('price_statuses', ['name' => 'Updated Price Status']);
    }
}
