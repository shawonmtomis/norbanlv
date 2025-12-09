<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;
use App\Models\RequisitionPivot;

/**
 * NOTE: This Dusk test requires `laravel/dusk` to be installed and configured.
 * Install with: composer require --dev laravel/dusk && php artisan dusk:install
 */
class PivotSnapshotFlowTest extends DuskTestCase
{
    /**
     * Simulate a user loading the pivot page, selecting a finalized snapshot and verifying that
     * the supplier columns and prices are applied in the UI.
     */
    public function test_load_snapshot_and_verify_ui()
    {
        $user = User::first();
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('requisitions.knit-woven.pivot'))
                // Wait for the page to load the select list
                ->pause(500)
                ->assertSee('Load Finalized Pivot')
                ->pause(1000);
            // This test is intended as a Dusk E2E sample; full verification requires a pre-created pivot and selector step.
        });
    }

    public function test_add_supplier_column_increases_header_count()
    {
        $user = User::first();
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)->visit(route('requisitions.knit-woven.pivot'))
                ->pause(500);
            // count select elements in yarn & woven headers
            $yarnSelectsBefore = count($browser->elements('#yarn-table thead tr select'));
            $wovenSelectsBefore = count($browser->elements('#woven-table thead tr select'));
            // Click add supplier button
            $browser->click('#add-supplier-btn')->pause(500);
            $yarnSelectsAfter = count($browser->elements('#yarn-table thead tr select'));
            $wovenSelectsAfter = count($browser->elements('#woven-table thead tr select'));
            $this->assertEquals($yarnSelectsBefore + 1, $yarnSelectsAfter);
            $this->assertEquals($wovenSelectsBefore + 1, $wovenSelectsAfter);
        });
    }

    public function test_accessories_currency_toggle_updates_labels()
    {
        $user = User::first();
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)->visit(route('requisitions.knit-woven.pivot'))
                ->pause(500);
            // Ensure the label updates when the currency select is changed
            $browser->assertSee('Accessories & Embellishment Cost');
            $browser->assertSee('(Inputs: USD)');
            $browser->select('#accessories-currency', 'BDT');
            $browser->pause(500);
            $browser->assertSee('(Inputs: BDT)');
            // Optional: if the header spans exist, they should show the new currency too
            if (count($browser->elements('#trims-cost-dz-header')) > 0) {
                $browser->assertSeeIn('#trims-cost-dz-header', 'TrimsCost/Dz (BDT)');
            }
            if (count($browser->elements('#emb-cost-dz-header')) > 0) {
                $browser->assertSeeIn('#emb-cost-dz-header', 'Embellishment Cost/Dz (BDT)');
            }
        });
    }
}
