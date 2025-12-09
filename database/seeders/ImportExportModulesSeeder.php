<?php

namespace Database\Seeders;

use App\Models\ImportExport\File;
use App\Models\ImportExport\ExportLc;
use App\Models\ImportExport\BtbLc;
use App\Models\ImportExport\LcYarnReceipt;
use App\Models\ImportExport\ExportBill;
use App\Models\System\Factory;
use App\Models\Buyer;
use App\Models\Style\Item;
use App\Models\System\Bank;
use App\Models\System\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ImportExportModulesSeeder extends Seeder
{
    public function run(): void
    {
        // Get sample data
        $factory = Factory::first();
        $buyer = Buyer::first();
        $item = \App\Models\Style\Item::first();
        $bank = Bank::first();
        $supplier = Supplier::first();
        $user = User::first();

        if (!$factory || !$buyer || !$item || !$bank || !$supplier || !$user) {
            $this->command->warn('Required data not found. Please seed factories, buyers, items, banks, suppliers, and users first.');
            return;
        }

        // Create sample files
        for ($i = 1; $i <= 3; $i++) {
            $file = File::create([
                'file_no' => 'FILE-' . date('Y') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'factory_id' => $factory->id,
                'buyer_id' => $buyer->id,
                'item_id' => $item->id,
                'bank_id' => $bank->id,
                'ud_no' => 'UD-' . strtoupper(Str::random(6)),
                'ud_date' => now()->subDays(rand(30, 90)),
                'job_no' => 'JOB-' . strtoupper(Str::random(6)),
                'shipment_start_date' => now()->addDays(rand(30, 60)),
                'shipment_end_date' => now()->addDays(rand(90, 120)),
                'order_qty' => rand(1000, 5000),
                'order_value' => rand(50000, 200000),
                'yarn_required' => rand(500, 2000),
                'status' => 'created',
                'notes' => 'Sample file ' . $i,
                'created_by' => $user->id,
            ]);

            // Create Export LC for first 2 files
            if ($i <= 2) {
                $exportLc = ExportLc::create([
                    'file_id' => $file->id,
                    'export_lc_no' => 'EXP-LC-' . strtoupper(Str::random(8)),
                    'export_lc_date' => now()->subDays(rand(20, 60)),
                    'order_qty' => $file->order_qty,
                    'order_value' => $file->order_value,
                    'per_pcs_yarn' => 0.5,
                    'yarn_required' => $file->order_qty * 0.5,
                ]);

                $file->update([
                    'yarn_required' => $exportLc->yarn_required,
                    'status' => 'export_lc_opened',
                ]);

                // Create BTB LC for first file
                if ($i == 1) {
                    $btbLc = BtbLc::create([
                        'file_id' => $file->id,
                        'supplier_id' => $supplier->id,
                        'btb_lc_no' => 'BTB-LC-' . strtoupper(Str::random(8)),
                        'btb_lc_date' => now()->subDays(rand(15, 45)),
                        'accessories_item' => 'Sample Accessories',
                        'btb_lc_qty_kgs' => $exportLc->yarn_required * 0.8,
                        'btb_lc_value' => rand(30000, 100000),
                        'rmg_qty' => rand(100, 500),
                        'ud_amd_no' => 'UD-AMD-' . strtoupper(Str::random(6)),
                        'yarn_qty_in_ud' => rand(200, 800),
                        'rmg_qty_in_ud' => rand(50, 200),
                        'status' => 'open',
                    ]);

                    $file->update(['status' => 'btb_lc_opened']);

                    // Create Yarn Receipt for first file
                    $yarnReceipt = LcYarnReceipt::create([
                        'file_id' => $file->id,
                        'btb_lc_id' => $btbLc->id,
                        'bill_entry_no' => 'BE-' . strtoupper(Str::random(8)),
                        'btmea_no' => 'BTMEA-' . strtoupper(Str::random(6)),
                        'yarn_received_qty' => $btbLc->btb_lc_qty_kgs * 0.6,
                        'received_date' => now()->subDays(rand(5, 20)),
                    ]);

                    // Create Export Bill for first file
                    $exportBill = ExportBill::create([
                        'file_id' => $file->id,
                        'invoice_no' => 'INV-' . strtoupper(Str::random(8)),
                        'invoice_date' => now()->subDays(rand(10, 30)),
                        'exp_no' => 'EXP-' . strtoupper(Str::random(8)),
                        'exp_date' => now()->subDays(rand(5, 20)),
                        'export_qty' => $exportLc->order_qty * 0.7,
                        'net_weight' => rand(500, 2000),
                        'invoice_value' => $exportLc->order_value * 0.7,
                        'realized_amount' => $exportLc->order_value * 0.5,
                        'realization_date' => now()->subDays(rand(1, 10)),
                        'short_realized_amount' => $exportLc->order_value * 0.2,
                        'bl_awb' => 'BL-' . strtoupper(Str::random(10)),
                        'shipping_bill' => 'SB-' . strtoupper(Str::random(8)),
                        'bank_bill' => 'BB-' . strtoupper(Str::random(8)),
                        'master_lc_no' => 'MASTER-LC-' . strtoupper(Str::random(6)),
                    ]);
                }
            }
        }

        $this->command->info('Import Export Statement Module sample data seeded successfully!');
    }
}

