<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportExport\File;

// Uncomment the line below to restore File ID 1
// File::withTrashed()->find(1)->restore();

// Uncomment the line below to restore File ID 2  
// File::withTrashed()->find(2)->restore();

echo "Files can be restored if needed.\n";
echo "Current deleted files:\n";
$deletedFiles = File::onlyTrashed()->get();
foreach ($deletedFiles as $file) {
    echo "ID: {$file->id} - File No: {$file->file_no} - Status: {$file->status}\n";
}