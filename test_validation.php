<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ImportExport\LcYarnReceipt;
use App\Models\ImportExport\BtbLc;
use App\Models\ImportExport\File;

echo "=== File 3 Complete Analysis ===\n";
$file = File::find(3);
if ($file) {
    echo "File No: " . $file->file_no . "\n";
    echo "Yarn Required: " . $file->yarn_required . " Kgs\n\n";
    
    echo "=== All BTB LCs for File 3 ===\n";
    $btbLcs = BtbLc::where('file_id', 3)->get();
    
    foreach ($btbLcs as $btbLc) {
        echo "BTB LC ID {$btbLc->id}: {$btbLc->btb_lc_no}\n";
        echo "  Quantity: {$btbLc->btb_lc_qty_kgs} Kgs\n";
        echo "  10% Tolerance: " . ($btbLc->btb_lc_qty_kgs * 1.1) . " Kgs\n";
        
        $receipts = LcYarnReceipt::where('btb_lc_id', $btbLc->id)->get();
        $btbTotal = 0;
        
        if ($receipts->count() > 0) {
            echo "  Yarn Receipts:\n";
            foreach ($receipts as $receipt) {
                echo "    Receipt ID {$receipt->id}: {$receipt->yarn_received_qty} Kgs\n";
                $btbTotal += $receipt->yarn_received_qty;
            }
            echo "  BTB Total Received: {$btbTotal} Kgs\n";
            
            if ($btbTotal > ($btbLc->btb_lc_qty_kgs * 1.1)) {
                echo "  ❌ EXCEEDS TOLERANCE!\n";
            } else {
                echo "  ✅ Within tolerance\n";
            }
        } else {
            echo "  No yarn receipts\n";
        }
        echo "\n";
    }
    
    echo "=== Check if Receipt ID 6 belongs to File 3 ===\n";
    $receipt6 = LcYarnReceipt::find(6);
    if ($receipt6) {
        echo "Receipt ID 6 File ID: " . $receipt6->file_id . "\n";
        echo "Receipt ID 6 BTB LC ID: " . $receipt6->btb_lc_id . "\n";
        echo "Receipt ID 6 Quantity: " . $receipt6->yarn_received_qty . " Kgs\n";
        
        if ($receipt6->file_id == 3) {
            echo "✅ Receipt 6 belongs to File 3\n";
            
            // Find the specific BTB LC
            $btbLc = BtbLc::find($receipt6->btb_lc_id);
            if ($btbLc) {
                echo "Associated BTB LC: {$btbLc->btb_lc_no}\n";
                
                // Get all receipts for this BTB LC
                $allBtbReceipts = LcYarnReceipt::where('btb_lc_id', $btbLc->id)->get();
                $total = 0;
                echo "All receipts for BTB LC {$btbLc->id}:\n";
                foreach ($allBtbReceipts as $r) {
                    echo "  ID {$r->id}: {$r->yarn_received_qty} Kgs\n";
                    $total += $r->yarn_received_qty;
                }
                
                echo "Current Total: {$total} Kgs\n";
                echo "After editing ID 6 to 2001: " . ($total - $receipt6->yarn_received_qty + 2001) . " Kgs\n";
            }
        } else {
            echo "❌ Receipt 6 does NOT belong to File 3\n";
        }
    }
}