<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\RequisitionPivot;
use App\Models\Requisitions\KnitYarnRequisition;
use App\Models\Requisitions\WovenFabricRequisition;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PivotFinalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pivot_finalize_persists_and_recalculates_totals()
    {
        $user = User::factory()->create(['is_active' => 1]);
        $this->actingAs($user);
        // Ensure user has finalize permission via Admin role for the test
        $adminRole = Role::firstWhere('name', 'Admin') ?: Role::create(['name' => 'Admin', 'description' => 'Admin role']);
        $permission = Permission::firstWhere('name', 'knit-woven-requisitions.finalize') ?: Permission::create(['name' => 'knit-woven-requisitions.finalize','description' => 'Can finalize pivots']);
        $adminRole->permissions()->syncWithoutDetaching([$permission->id]);
        $user->roles()->syncWithoutDetaching([$adminRole->id]);

        // Create a Knit Yarn Requisition
        $knit = KnitYarnRequisition::create([
            'sl' => 1,
            'style' => 'SAMPLE_STYLE',
            'yarn_count' => '40s',
            'composition' => '80/20',
            'fabric_type' => 'Single',
            'total_req_yarn' => 100,
            'stock_yarn' => 20,
            'order_qty' => 1000,
            'is_active' => true,
        ]);

        // Create a Woven Fabric Requisition
        $woven = WovenFabricRequisition::create([
            'sl' => 2,
            'style' => 'WOVEN_STYLE',
            'composition' => '100%',
            'fabrication' => 'Plain',
            'total_req_yarn' => 50,
            'stock_yarn' => 10,
            'order_qty' => 200,
            'is_active' => true,
        ]);

        // Prepare payload: set user-provided prices for first group
        $payload = [
            'yarn_price' => [0 => '2'], // USD/Kg -> (20 + 80) * 2 = 200
            'yarn_stock' => [0 => '20'],
            'yarn_need' => [0 => '80'],
            'woven_price' => [0 => '1.5'], // USD/Yd -> (10 + 40) * 1.5 = 75
            'woven_stock' => [0 => '10'],
            'woven_need' => [0 => '40'],
            'buyer_id' => [],
            'brand_id' => [],
            'style' => [],
            'entry_date_from' => null,
            'entry_date_to' => null,
            'delivery_date_from' => null,
            'delivery_date_to' => null,
            'dollar_rate' => '85',
            'accessories_currency' => 'BDT',
            'knit_cost_bdt' => [0 => '0.50'],
            'dye_cost_bdt' => [0 => '0.25'],
            'trims_cost_dz' => [0 => '0.10'],
            'emb_cost_dz' => [0 => '0.05'],
        ];

        $response = $this->post(route('requisitions.knit-woven.pivot.updateFinal'), $payload);
        $response->assertRedirect(route('requisitions.knit-woven.pivot'));

        $pivot = RequisitionPivot::latest()->first();
        $this->assertNotNull($pivot);
        $this->assertEquals(200, (int) round($pivot->totals['yarn_cost']));
        $this->assertEquals(75, (int) round($pivot->totals['woven_cost']));
        // Ensure dollar rate and accessories currency were saved
        $this->assertEquals(85, (int) round($pivot->totals['dollar_rate'] ?? 0));
        $this->assertEquals('BDT', ($pivot->totals['accessories_currency'] ?? ''));
        // Per-row arrays should be present and saved
        $this->assertEquals('0.50', $pivot->totals['knit_cost_rows'][0] ?? null);
        $this->assertEquals('0.25', $pivot->totals['dye_cost_rows'][0] ?? null);
        $this->assertEquals('0.10', $pivot->totals['trim_cost_rows'][0] ?? null);
        $this->assertEquals('0.05', $pivot->totals['emb_cost_rows'][0] ?? null);
        // New total fields should be present
        $this->assertArrayHasKey('knit_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('dye_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('accessories_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('embellishment_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('others', $pivot->totals ?? []);
        $this->assertIsNumeric($pivot->totals['knit_total'] ?? null);
        $this->assertIsNumeric($pivot->totals['dye_total'] ?? null);

        // Assert finalized list and show routes work
        $listResponse = $this->get(route('requisitions.knit-woven.pivot.finalized.index'));
        $listResponse->assertStatus(200)->assertSee('Finalized Pivot Snapshots');

        $showResponse = $this->get(route('requisitions.knit-woven.pivot.finalized.show', ['pivot' => $pivot->id]));
        $showResponse->assertStatus(200)->assertSee('Pivot Snapshot');

        // Check supplier headers are stored and visible
        $this->assertArrayHasKey('yarn', $pivot->supplier_headers ?? []);
        $this->assertArrayHasKey('woven', $pivot->supplier_headers ?? []);

        // Test JSON endpoint for the pivot
        $jsonResponse = $this->getJson(route('requisitions.knit-woven.pivot.finalized.json', ['pivot' => $pivot->id]));
        $jsonResponse->assertStatus(200);
        $jsonResponse->assertJsonStructure(['id', 'name', 'finalized_at', 'supplier_headers', 'rows', 'totals' => ['dollar_rate', 'accessories_currency', 'knit_cost_rows', 'dye_cost_rows', 'trim_cost_rows', 'emb_cost_rows', 'style_summary', 'total_fob', 'knit_total', 'dye_total', 'accessories_total', 'embellishment_total', 'others']]);

        // Verify totals contain knit/dye/trim/emb arrays if present
        $this->assertArrayHasKey('knit_cost_rows', $pivot->totals ?? []);
        $this->assertArrayHasKey('dye_cost_rows', $pivot->totals ?? []);
        $this->assertArrayHasKey('trim_cost_rows', $pivot->totals ?? []);
        $this->assertArrayHasKey('emb_cost_rows', $pivot->totals ?? []);
        $this->assertArrayHasKey('knit_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('style_summary', $pivot->totals ?? []);
        $this->assertArrayHasKey('total_fob', $pivot->totals ?? []);
    }

    public function test_user_without_permission_cannot_finalize_pivot()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('requisitions.knit-woven.pivot.updateFinal'), []);
        $response->assertStatus(403);
    }

    public function test_admin_with_permission_can_finalize_pivot()
    {
        $user = User::first();
        $this->actingAs($user);
        // Ensure the Admin role has the permission and the user has Admin role
        $adminRole = Role::firstWhere('name', 'Admin');
        if (!$adminRole) $adminRole = Role::factory()->create(['name' => 'Admin']);
        $user->roles()->syncWithoutDetaching([$adminRole->id]);

        $perm = Permission::firstWhere('name', 'knit-woven-requisitions.finalize');
        if (!$perm) $perm = Permission::create(['name'=>'knit-woven-requisitions.finalize','description'=>'Can finalize pivots']);
        $adminRole->permissions()->syncWithoutDetaching([$perm->id]);

        // Create minimal requisitions to avoid validation errors
        $knit = KnitYarnRequisition::create(['sl' => 1, 'style' => 'TEST', 'yarn_count' => '40s', 'composition' => '80/20', 'fabric_type' => 'Single', 'total_req_yarn' => 1, 'stock_yarn' => 0, 'order_qty' => 1, 'is_active' => true]);

        $response = $this->post(route('requisitions.knit-woven.pivot.updateFinal'), []);
        $response->assertStatus(302);
        $this->assertDatabaseCount('requisition_pivots', 1);
    }

    public function test_print_route_returns_printable_content()
    {
        $user = User::first();
        $this->actingAs($user);
        $adminRole = Role::firstWhere('name', 'Admin') ?: Role::create(['name' => 'Admin', 'description' => 'Admin role']);
        $perm = Permission::firstWhere('name', 'knit-woven-requisitions.finalize') ?: Permission::create(['name'=>'knit-woven-requisitions.finalize','description'=>'Can finalize pivots']);
        $adminRole->permissions()->syncWithoutDetaching([$perm->id]);
        $user->roles()->syncWithoutDetaching([$adminRole->id]);

        // Finalize with simple payload to create pivot
        $payload = ['yarn_price' => [0 => '2'], 'yarn_stock' => [0 => '0'], 'yarn_need' => [0 => '1']];
        $response = $this->post(route('requisitions.knit-woven.pivot.updateFinal'), $payload);
        $pivot = RequisitionPivot::latest()->first();
        $this->assertNotNull($pivot);

        $printResp = $this->get(route('requisitions.knit-woven.pivot.finalized.print', ['pivot' => $pivot->id]));
        $printResp->assertStatus(200);
        $printResp->assertSee('Pivot Snapshot');
        $printResp->assertSee(number_format($pivot->totals['yarn_cost'] ?? 0, 2));
        // Assert the human-readable heading is present in the rendered output - allow both HTML-entity encoded and raw ampersand versions
        $this->assertMatchesRegularExpression('/Knitting\s*(&amp;|&)\s*Dyeing Cost/i', $printResp->getContent());
    }

    public function test_pivot_update_recalculates_totals()
    {
        $user = User::first();
        $this->actingAs($user);
        // Create minimal records
        $knit = KnitYarnRequisition::create(['sl' => 1, 'style' => 'TEST', 'yarn_count' => '40s', 'composition' => '80/20', 'fabric_type' => 'Single', 'total_req_yarn' => 100, 'stock_yarn' => 20, 'order_qty' => 100, 'is_active' => true]);
        $woven = WovenFabricRequisition::create(['sl' => 2, 'style' => 'WOVEN', 'composition' => '100%', 'fabrication' => 'Plain', 'total_req_yarn' => 50, 'stock_yarn' => 10, 'order_qty' => 100, 'is_active' => true]);

        // Post updated prices (manual yarn price and woven price for first group)
        $payload = [
            'yarn_price' => [0 => '3.50'], // (20 + 80) * 3.5 = 350
            'yarn_stock' => [0 => '20'],
            'yarn_need' => [0 => '80'],
            'woven_price' => [0 => '2.50'], // (10 + 40) * 2.5 = 125
            'woven_stock' => [0 => '10'],
            'woven_need' => [0 => '40'],
            'buyer_id' => [],
            'brand_id' => [],
            'style' => [],
            'entry_date_from' => null,
            'entry_date_to' => null,
            'delivery_date_from' => null,
            'delivery_date_to' => null,
        ];

        $response = $this->post(route('requisitions.knit-woven.pivot.update'), $payload);
        $response->assertStatus(200);
        // The pivot update persists a pending snapshot with recalculated totals – verify DB values
        $pivot = RequisitionPivot::latest()->first();
        $this->assertNotNull($pivot);
        $this->assertEquals(350, (int) round($pivot->totals['yarn_cost'] ?? 0));
        $this->assertEquals(125, (int) round($pivot->totals['woven_cost'] ?? 0));
    }

    public function test_pivot_update_persists_pending_snapshot_and_can_be_approved()
    {
        $user = User::first();
        $this->actingAs($user);
        // Ensure the Admin role has approve permission
        $adminRole = Role::firstWhere('name', 'Admin') ?: Role::create(['name' => 'Admin']);
        $perm = Permission::firstWhere('name', 'knit-woven-requisitions.approve') ?: Permission::create(['name' => 'knit-woven-requisitions.approve', 'description' => 'Can approve knitted/woven pivots']);
        $adminRole->permissions()->syncWithoutDetaching([$perm->id]);
        $user->roles()->syncWithoutDetaching([$adminRole->id]);

        $knit = KnitYarnRequisition::create(['sl' => 1, 'style' => 'TEST', 'yarn_count' => '40s', 'composition' => '80/20', 'fabric_type' => 'Single', 'total_req_yarn' => 10, 'stock_yarn' => 2, 'order_qty' => 100, 'is_active' => true]);

        $payload = ['yarn_price' => [0 => '5'], 'yarn_stock' => [0 => '2'], 'yarn_need' => [0 => '8'], 'buyer_id' => [], 'brand_id' => [], 'style' => [], 'entry_date_from' => null, 'entry_date_to' => null, 'delivery_date_from' => null, 'delivery_date_to' => null];
        $response = $this->post(route('requisitions.knit-woven.pivot.update'), $payload);
        $response->assertStatus(200);

        // There should now be a pending snapshot in DB
        $pivot = RequisitionPivot::latest()->first();
        $this->assertEquals('pending', $pivot->status);
        $this->assertArrayHasKey('knit_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('dye_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('accessories_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('embellishment_total', $pivot->totals ?? []);
        $this->assertArrayHasKey('others', $pivot->totals ?? []);
        $this->assertIsNumeric($pivot->totals['knit_total'] ?? null);

        // Approve pivot via route (acting as Admin)
        $approveResp = $this->post(route('requisitions.knit-woven.pivot.finalized.approve', $pivot->id));
        $approveResp->assertStatus(302);
        $pivot->refresh();
        $this->assertEquals('approved', $pivot->status);
        $this->assertNotNull($pivot->approved_by);
        $this->assertNotNull($pivot->approved_at);
    }

    public function test_finalize_with_style_filter_saves_only_matching_yarn_rows()
    {
        $user = User::first();
        $this->actingAs($user);
        $adminRole = Role::firstWhere('name', 'Admin') ?: Role::create(['name' => 'Admin']);
        $perm = Permission::firstWhere('name', 'knit-woven-requisitions.finalize') ?: Permission::create(['name'=>'knit-woven-requisitions.finalize','description'=>'Can finalize pivots']);
        $adminRole->permissions()->syncWithoutDetaching([$perm->id]);
        $user->roles()->syncWithoutDetaching([$adminRole->id]);

        // Create two knit yarn rows with different yarn counts (to be grouped separately)
        $knitA = KnitYarnRequisition::create(['sl' => 1, 'style' => 'SINGLE_STYLE', 'yarn_count' => '20s', 'composition' => '100% Cotton', 'fabric_type' => 'Single', 'total_req_yarn' => 100, 'stock_yarn' => 10, 'order_qty' => 100, 'is_active' => true]);
        $knitB = KnitYarnRequisition::create(['sl' => 2, 'style' => 'OTHER_STYLE', 'yarn_count' => '34s', 'composition' => '80/20', 'fabric_type' => 'Single', 'total_req_yarn' => 200, 'stock_yarn' => 20, 'order_qty' => 200, 'is_active' => true]);

        // Finalize pivot limiting to only SINGLE_STYLE
        $payload = [
            'yarn_price' => [0 => '3.00'],
            'yarn_stock' => [0 => '10'],
            'yarn_need' => [0 => '90'],
            'buyer_id' => [],
            'brand_id' => [],
            'style' => ['SINGLE_STYLE'],
        ];

        $resp = $this->post(route('requisitions.knit-woven.pivot.updateFinal'), $payload);
        $resp->assertRedirect(route('requisitions.knit-woven.pivot'));
        $pivot = RequisitionPivot::latest()->first();
        $this->assertNotNull($pivot);
        $yarnRows = $pivot->rows['yarn'] ?? [];
        $this->assertNotEmpty($yarnRows, 'Expected yarn rows to be saved for SINGLE_STYLE');
        // All saved yarn rows must have yarn_count '20s' since we finalised only SINGLE_STYLE
        foreach ($yarnRows as $row) {
            $this->assertEquals('20s', $row['yarn_count'] ?? null);
        }
    }

}
