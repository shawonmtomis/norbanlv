<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportExport\BtbLc;

$btbLcs = BtbLc::all();

echo "=== BTB LC Debug ===\n";
foreach ($btbLcs as $btb) {
    echo "ID: {$btb->id}\n";
    echo "File ID: {$btb->file_id}\n";
    echo "BTB LC No: {$btb->btb_lc_no}\n";
    echo "Status: {$btb->status}\n";
    echo "---\n";
}