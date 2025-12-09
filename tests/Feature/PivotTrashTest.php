<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Role;
use App\Models\RequisitionPivot;
use App\Models\Buyer;

class PivotTrashTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // Ensure roles table seeded minimally
        Role::firstOrCreate(['name' => 'Super Admin']);
        Role::firstOrCreate(['name' => 'Admin']);
    }

    public function test_admin_can_soft_delete_and_restore_and_force_delete_pivots()
    {
        // Create admin user and assign Super Admin role (attach by id and reload to ensure in-memory relation present)
        $role = Role::where('name', 'Super Admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role->id);
        $user->load('roles');
        $this->assertTrue($user->hasRole('Super Admin'));

        $this->actingAs($user);

        // Create a pivot
        $pivot = RequisitionPivot::create([
            'name' => 'Test Pivot',
            'user_id' => $user->id,
            'filters' => [],
            'rows' => ['yarn' => [], 'woven' => []],
            'totals' => ['yarn_cost' => 10],
            'status' => 'approved',
        ]);

        // Soft delete via delete route
        $response = $this->delete(route('requisitions.knit-woven.pivot.finalized.delete', $pivot->id));
        $response->assertRedirect(route('requisitions.knit-woven.pivot.finalized.index'));
        $this->assertSoftDeleted('requisition_pivots', ['id' => $pivot->id]);

        // Trash view should show the pivot. Use the index with show_deleted flag as an alternative
        $trashResponse = $this->get('/apps/requisitions/knit-woven/pivot/finalized?show_deleted=1');
        $trashResponse->assertStatus(200);
        $trashResponse->assertSee('Test Pivot');

        // Also confirm that trash view shows fallback names when pivot name is missing
        $buyer = Buyer::create(['name' => 'ABC Buyer', 'is_active' => true]);
        $pivot2 = RequisitionPivot::create([
            'name' => null,
            'user_id' => $user->id,
            'filters' => ['buyer_id' => [$buyer->id]],
            'rows' => ['yarn' => [], 'woven' => []],
            'totals' => ['yarn_cost' => 0],
            'status' => 'approved',
            'finalized_at' => now()
        ]);
        $this->delete(route('requisitions.knit-woven.pivot.finalized.delete', $pivot2->id));
        $trashViewResp = $this->get('/apps/requisitions/knit-woven/pivot/finalized/trash');
        $trashViewResp->assertStatus(200);
        $expected = 'Pre-Budget-' . $buyer->name . '-' . now()->format('j/n/Y');
        $trashViewResp->assertSeeText($expected);

        // Bulk restore
        $restoreResponse = $this->post('/apps/requisitions/knit-woven/pivot/finalized/bulk-restore', ['ids' => [$pivot->id]]);
        $restoreResponse->assertRedirect(route('requisitions.knit-woven.pivot.finalized.trash'));
        $this->assertDatabaseHas('requisition_pivots', ['id' => $pivot->id, 'deleted_at' => null]);

        // Soft delete again to test force delete
        $this->delete(route('requisitions.knit-woven.pivot.finalized.delete', $pivot->id));
        $this->assertSoftDeleted('requisition_pivots', ['id' => $pivot->id]);

        // Permanently delete via single delete route (applicability: trashed -> permanent) as an Admin
        $forceDeleteResponse = $this->delete('/apps/requisitions/knit-woven/pivot/finalized/' . $pivot->id);
        $forceDeleteResponse->assertRedirect('/apps/requisitions/knit-woven/pivot/finalized');
        $this->assertDatabaseMissing('requisition_pivots', ['id' => $pivot->id]);
    }
}
