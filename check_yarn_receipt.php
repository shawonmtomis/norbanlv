<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ImportExport\LcYarnReceipt;
use App\Models\ImportExport\BtbLc;

// Check yarn receipt ID 6 details
$yarnReceipt = LcYarnReceipt::find(6);

if (!$yarnReceipt) {
    echo "Yarn receipt with ID 6 not found\n";
    exit;
}

echo "=== Yarn Receipt ID 6 Details ===\n";
echo "Receipt ID: " . $yarnReceipt->id . "\n";
echo "File ID: " . $yarnReceipt->file_id . "\n";
echo "BTB LC ID: " . ($yarnReceipt->btb_lc_id ?? 'None') . "\n";
echo "Current Quantity: " . $yarnReceipt->yarn_received_qty . " Kgs\n";

echo "\n=== All Yarn Receipts for File ID " . $yarnReceipt->file_id . " ===\n";
$allFileReceipts = LcYarnReceipt::where('file_id', $yarnReceipt->file_id)->get();
$fileTotalReceived = 0;

foreach ($allFileReceipts as $receipt) {
    echo "Receipt ID {$receipt->id}: {$receipt->yarn_received_qty} Kgs (BTB LC: {$receipt->btb_lc_id})";
    if ($receipt->id == 6) echo " (Target for edit)";
    echo "\n";
    $fileTotalReceived += $receipt->yarn_received_qty;
}

echo "File Total Received: " . $fileTotalReceived . " Kgs\n";

// Calculate what would happen if we edit receipt 6 from 2000 to 2001
$afterFileEdit = $fileTotalReceived - $yarnReceipt->yarn_received_qty + 2001;
echo "After editing Receipt ID 6 to 2001 Kgs: " . $afterFileEdit . " Kgs (File Total)\n";

// Check if BTB LC ID 6 has any yarn receipts for this file
if ($yarnReceipt->btb_lc_id) {
    echo "\n=== Yarn Receipts for BTB LC ID {$yarnReceipt->btb_lc_id} ===\n";
    $btbLcReceipts = LcYarnReceipt::where('btb_lc_id', $yarnReceipt->btb_lc_id)->get();
    $btbTotalReceived = 0;

    foreach ($btbLcReceipts as $receipt) {
        echo "Receipt ID {$receipt->id}: {$receipt->yarn_received_qty} Kgs";
        if ($receipt->id == 6) echo " (Target for edit)";
        echo "\n";
        $btbTotalReceived += $receipt->yarn_received_qty;
    }

    echo "BTB LC Total Received: " . $btbTotalReceived . " Kgs\n";

    // Calculate what would happen if we edit receipt 6 from 2000 to 2001 for BTB LC
    $afterBtbEdit = $btbTotalReceived - $yarnReceipt->yarn_received_qty + 2001;
    echo "After editing Receipt ID 6 to 2001 Kgs: " . $afterBtbEdit . " Kgs (BTB LC Total)\n";

    // Get BTB LC details
    $btbLc = BtbLc::find($yarnReceipt->btb_lc_id);
    if ($btbLc) {
        echo "BTB LC Quantity: " . $btbLc->btb_lc_qty_kgs . " Kgs\n";
        $tolerance = $btbLc->btb_lc_qty_kgs * 1.1;
        echo "10% tolerance limit: " . $tolerance . " Kgs\n";

        if ($afterBtbEdit > $tolerance) {
            echo "VALIDATION ERROR: BTB LC total ({$afterBtbEdit} Kgs) exceeds tolerance ({$tolerance} Kgs)\n";
        } else {
            echo "BTB LC validation: OK\n";
        }
    }
}