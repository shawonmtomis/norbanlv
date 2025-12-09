<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RequisitionPivot;
use App\Models\User;
use App\Models\Buyer;
use App\Models\Role;
use App\Models\Requisitions\KnitYarnRequisition;
use App\Models\Requisitions\WovenFabricRequisition;

class PivotFinalizedViewTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function finalized_show_displays_total_fob_and_supplier_price_fallback()
    {
        // Create a user and act as them
        $user = User::factory()->create();

        // Build a pivot with rows but no supplier_prices
        $pivot = RequisitionPivot::create([
            'name' => 'Test Pivot',
            'user_id' => $user->id,
            'rows' => [
                'yarn' => [
                    [
                        'yarn_count' => '40/2',
                        'composition' => 'Cotton',
                        'fabric_type' => 'Jersey',
                        'total_req' => 10,
                        'unit_price' => 2.50,
                        'row_value' => 25
                    ]
                ],
                'woven' => []
            ],
            'supplier_headers' => ['yarn' => [], 'woven' => []],
            'totals' => ['yarn_cost' => 25, 'total_fob' => 25],
            'status' => 'approved',
            'finalized_at' => now()
        ]);

        $response = $this->actingAs($user)->get(route('requisitions.knit-woven.pivot.finalized.show', $pivot));
        $response->assertStatus(200);
        // Expect totals and supplier price fallback (unit_price) to be present in HTML
        $response->assertSee('$25.00');
        $response->assertSee('2.50');
    }

    /** @test */
    public function finalized_print_displays_total_fob_and_supplier_price_fallback()
    {
        $user = User::factory()->create();
        $pivot = RequisitionPivot::create([
            'name' => 'Test Pivot Print',
            'user_id' => $user->id,
            'rows' => [
                'yarn' => [
                    [
                        'yarn_count' => '40/2',
                        'composition' => 'Cotton',
                        'fabric_type' => 'Jersey',
                        'total_req' => 10,
                        'unit_price' => 2.50,
                        'row_value' => 25
                    ]
                ],
                'woven' => []
            ],
            'supplier_headers' => ['yarn' => [], 'woven' => []],
            'totals' => ['yarn_cost' => 25],
            'status' => 'approved',
            'finalized_at' => now()
        ]);

        $response = $this->actingAs($user)->get(route('requisitions.knit-woven.pivot.finalized.print', $pivot));
        $response->assertStatus(200);
        $response->assertSee('$25.00');
        $response->assertSee('2.50');
    }

    /** @test */
    public function finalized_show_displays_supplier_header_name_and_does_not_fallback_to_unit_price_in_supplier_columns()
    {
        $user = User::factory()->create();
        $pivot = RequisitionPivot::create([
            'name' => 'Header Test Pivot',
            'user_id' => $user->id,
            'rows' => [
                'yarn' => [
                    [
                        'yarn_count' => '40/2',
                        'composition' => 'Cotton',
                        'fabric_type' => 'Jersey',
                        'total_req' => 10,
                        'unit_price' => 2.50,
                        'row_value' => 25,
                        'supplier_prices' => []
                    ]
                ],
                'woven' => []
            ],
            // Store non-numeric supplier header with name only
            'supplier_headers' => ['yarn' => [['name' => 'Acme Supplies']], 'woven' => []],
            'totals' => ['yarn_cost' => 25],
            'status' => 'approved',
            'finalized_at' => now()
        ]);

        $response = $this->actingAs($user)->get(route('requisitions.knit-woven.pivot.finalized.show', $pivot));
        $response->assertStatus(200);
        // Header should show 'Acme Supplies'
        $response->assertSee('Acme Supplies');
        // Supplier column should not show unit price (which is 2.50) unless there is a supplier price recorded
        // Unit price appears in the Unit Price column, so ensure that we don't see '2.50' in supplier price cell by checking only single occurrence in page
        $this->assertSame(1, substr_count($response->getContent(), '2.50'));
    }

    /** @test */
    public function finalize_endpoint_persists_total_fob_and_default_name()
    {
        $this->withoutExceptionHandling();
        $adminUser = User::factory()->create();
        // create and attach Super Admin role
        $role = Role::create(['name' => 'Super Admin', 'description' => 'Super']);
        $adminUser->roles()->attach($role->id);

        $buyer = Buyer::create(['name' => 'ZXY', 'is_active' => true]);
        // Create some requisition records for buyer
        KnitYarnRequisition::create(['buyer_id' => $buyer->id, 'fob_value' => 123.45, 'sl' => 1]);
        WovenFabricRequisition::create(['buyer_id' => $buyer->id, 'fob_value' => 67.89, 'sl' => 2]);

        $response = $this->actingAs($adminUser)->post(route('requisitions.knit-woven.pivot.updateFinal'), [
            'buyer_id' => [$buyer->id],
            // ensure minimal payload
            'name' => null,
        ]);
        $response->assertRedirect(route('requisitions.knit-woven.pivot'));

        $pivot = RequisitionPivot::orderByDesc('id')->first();
        $this->assertNotNull($pivot);
        $expectedTotalFob = 123.45 + 67.89;
        $this->assertEquals(round($expectedTotalFob, 2), round($pivot->totals['total_fob'], 2));
        $this->assertTrue(((float)($pivot->totals['others'] ?? 0)) >= 0);
        $expectedName = 'Pre-Budget-ZXY-' . now()->format('j/n/Y');
        $this->assertEquals($expectedName, $pivot->name);
    }

    /** @test */
    public function finalized_index_shows_fallback_name_using_buyer_when_name_missing()
    {
        $adminUser = User::factory()->create();
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $adminUser->roles()->attach($role->id);

        $buyer = Buyer::create(['name' => 'XYZ Ltd', 'is_active' => true]);

        $pivot = RequisitionPivot::create([
            'name' => null,
            'user_id' => $adminUser->id,
            'filters' => ['buyer_id' => [$buyer->id]],
            'rows' => ['yarn' => [], 'woven' => []],
            'totals' => ['yarn_cost' => 0],
            'status' => 'approved',
            'finalized_at' => now()
        ]);

        $response = $this->actingAs($adminUser)->get(route('requisitions.knit-woven.pivot.finalized.index'));
        $this->assertEquals(200, $response->getStatusCode());
        $expected = 'Pre-Budget-' . $buyer->name . '-' . now()->format('j/n/Y');
        $response->assertSeeText($expected);
    }
}
