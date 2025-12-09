<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportExport\File;
use Illuminate\Support\Facades\DB;

// Check all files in raw database
$rawFiles = DB::select('SELECT id, file_no, status FROM import_export_files');

echo "=== Raw Files from Database ===\n";
foreach ($rawFiles as $file) {
    echo "ID: {$file->id}\n";
    echo "File No: {$file->file_no}\n"; 
    echo "Status: {$file->status}\n";
    echo "---\n";
}

echo "\n=== Files from Model ===\n";
$modelFiles = File::all();
foreach ($modelFiles as $file) {
    echo "ID: {$file->id}\n";
    echo "File No: {$file->file_no}\n";
    echo "Status: {$file->status}\n";
    echo "---\n";
}