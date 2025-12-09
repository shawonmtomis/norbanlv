<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportExport\File;

$files = File::with(['exportLcs', 'btbLcs'])->get();

echo "=== File Status Debug ===\n";
foreach ($files as $file) {
    echo "File ID: {$file->id}\n";
    echo "File No: {$file->file_no}\n";
    echo "Status: {$file->status}\n";
    echo "Export LCs Count: " . $file->exportLcs->count() . "\n";
    echo "BTB LCs Count: " . $file->btbLcs->count() . "\n";
    echo "Export LCs: " . $file->exportLcs->pluck('export_lc_no')->join(', ') . "\n";
    echo "BTB LCs: " . $file->btbLcs->pluck('btb_lc_no')->join(', ') . "\n";
    echo "---\n";
}