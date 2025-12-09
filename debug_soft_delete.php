<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportExport\File;

echo "=== All Files (including soft deleted) ===\n";
$allFiles = File::withTrashed()->get();
foreach ($allFiles as $file) {
    echo "ID: {$file->id}\n";
    echo "File No: {$file->file_no}\n";
    echo "Status: {$file->status}\n";
    echo "Deleted At: " . ($file->deleted_at ? $file->deleted_at : 'Not Deleted') . "\n";
    echo "---\n";
}

echo "\n=== Active Files Only ===\n";  
$activeFiles = File::all();
foreach ($activeFiles as $file) {
    echo "ID: {$file->id}\n";
    echo "File No: {$file->file_no}\n";
    echo "Status: {$file->status}\n";
    echo "---\n";
}