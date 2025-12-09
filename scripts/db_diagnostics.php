<?php
// Diagnostics for SQLite DB to help with disk I/O errors
// Usage: php scripts/db_diagnostics.php

echo "SQLite DB diagnostics\n";
$dbFile = __DIR__ . '/../database/database.sqlite';
if (!file_exists($dbFile)) {
    echo "Database file not found: $dbFile\n";
    exit(2);
}

echo "Database path: $dbFile\n";
echo "Filesize: " . filesize($dbFile) . " bytes\n";
echo "Last modified: " . date('Y-m-d H:i:s', filemtime($dbFile)) . "\n";

// Check for WAL/SHM
$wal = $dbFile . '-wal';
$shm = $dbFile . '-shm';
echo "WAL exists: " . (file_exists($wal) ? 'yes' : 'no') . "\n";
echo "SHM exists: " . (file_exists($shm) ? 'yes' : 'no') . "\n";

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to SQLite successfully\n";

    // Run PRAGMA integrity_check
    echo "Running PRAGMA integrity_check...\n";
    $stmt = $pdo->query('PRAGMA integrity_check;');
    $result = $stmt->fetchColumn();
    echo "PRAGMA integrity_check result: $result\n";

    // Run PRAGMA quick_check
    echo "Running PRAGMA quick_check...\n";
    $stmt = $pdo->query('PRAGMA quick_check;');
    $qresult = $stmt->fetchColumn();
    echo "PRAGMA quick_check result: $qresult\n";

} catch (Exception $e) {
    echo "PDO Exception: " . $e->getMessage() . "\n";
    exit(1);
}

// Check disk free space on C:\ drive (Windows)
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    $drive = substr(realpath($dbFile), 0, 2);
    echo "Drive: $drive\n";
    $df = disk_free_space($drive . '\\');
    echo "Free space: " . ($df === false ? 'Unknown' : number_format($df) . ' bytes') . "\n";
}

echo "Done\n";

?>
