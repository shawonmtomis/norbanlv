<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Productions\ProductionFileStatus;
use App\Models\Productions\GarmentProductionStatus;
use App\Models\BulkHanger\BulkHangerStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductionsAndBulkHangerCrudTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a simple user without factory for testing
        $this->user = User::create([
            'emp_id' => 'TEST002',
            'full_name' => 'Test User Productions',
            'username' => 'testproductions',
            'email' => 'testproductions@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $this->actingAs($this->user);
    }

    /** @test */
    public function test_production_file_status_crud_operations()
    {
        // Create
        $response = $this->post(route('productions.production-file-statuses.store'), [
            'name' => 'Test Production File Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('productions.production-file-statuses.index'));
        $this->assertDatabaseHas('production_file_statuses', ['name' => 'Test Production File Status']);

        $status = ProductionFileStatus::where('name', 'Test Production File Status')->first();

        // Read/Index
        $response = $this->get(route('productions.production-file-statuses.index'));
        $response->assertStatus(200);
        $response->assertSee('Test Production File Status');

        // Update
        $response = $this->put(route('productions.production-file-statuses.update', $status), [
            'name' => 'Updated Production File Status',
            'description' => 'Updated Description',
            'is_active' => '0',
        ]);
        $response->assertRedirect(route('productions.production-file-statuses.index'));
        $this->assertDatabaseHas('production_file_statuses', ['name' => 'Updated Production File Status']);

        // Delete
        $response = $this->delete(route('productions.production-file-statuses.destroy', $status));
        $response->assertRedirect(route('productions.production-file-statuses.index'));
        $this->assertDatabaseMissing('production_file_statuses', ['id' => $status->id]);
    }

    /** @test */
    public function test_garment_production_status_crud_operations()
    {
        // Create
        $response = $this->post(route('productions.garment-production-statuses.store'), [
            'name' => 'Test Garment Production Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('productions.garment-production-statuses.index'));
        $this->assertDatabaseHas('garment_production_statuses', ['name' => 'Test Garment Production Status']);

        $status = GarmentProductionStatus::where('name', 'Test Garment Production Status')->first();

        // Read/Index
        $response = $this->get(route('productions.garment-production-statuses.index'));
        $response->assertStatus(200);

        // Update
        $response = $this->put(route('productions.garment-production-statuses.update', $status), [
            'name' => 'Updated Garment Production Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('productions.garment-production-statuses.index'));

        // Delete
        $response = $this->delete(route('productions.garment-production-statuses.destroy', $status));
        $response->assertRedirect(route('productions.garment-production-statuses.index'));
    }

    /** @test */
    public function test_bulk_hanger_status_crud_operations()
    {
        // Create
        $response = $this->post(route('bulkhanger.bulk-hanger-statuses.store'), [
            'name' => 'Test Bulk Hanger Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('bulkhanger.bulk-hanger-statuses.index'));
        $this->assertDatabaseHas('bulk_hanger_statuses', ['name' => 'Test Bulk Hanger Status']);

        $status = BulkHangerStatus::where('name', 'Test Bulk Hanger Status')->first();

        // Read/Index
        $response = $this->get(route('bulkhanger.bulk-hanger-statuses.index'));
        $response->assertStatus(200);

        // Update
        $response = $this->put(route('bulkhanger.bulk-hanger-statuses.update', $status), [
            'name' => 'Updated Bulk Hanger Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('bulkhanger.bulk-hanger-statuses.index'));

        // Delete
        $response = $this->delete(route('bulkhanger.bulk-hanger-statuses.destroy', $status));
        $response->assertRedirect(route('bulkhanger.bulk-hanger-statuses.index'));
    }
}
