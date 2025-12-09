<?php
// Attempt to checkpoint WAL and recover DB using PDO and shell sqlite3 if available.
// Usage: php scripts/db_try_recover.php

$dbFile = __DIR__ . '/../database/database.sqlite';
$wal = $dbFile . '-wal';
$shm = $dbFile . '-shm';

echo "Attempting DB recovery: $dbFile\n";
if (!file_exists($dbFile)) {
    echo "DB file missing: $dbFile\n";
    exit(2);
}

// Make backup copies
$backupDir = __DIR__ . '/../database/backup_' . date('Ymd_His');
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}
copy($dbFile, $backupDir . '/database.sqlite');
if (file_exists($wal)) copy($wal, $backupDir . '/database.sqlite-wal');
if (file_exists($shm)) copy($shm, $backupDir . '/database.sqlite-shm');

echo "Backups written to: $backupDir\n";

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to DB via PDO\n";
    echo "Running PRAGMA wal_checkpoint(TRUNCATE)\n";
    $pdo->exec('PRAGMA wal_checkpoint(TRUNCATE);');
    echo "Checkpoint attempted.\n";

    echo "Running PRAGMA integrity_check...\n";
    $res = $pdo->query('PRAGMA integrity_check;')->fetchColumn();
    echo "integrity_check: $res\n";
    if ($res === 'ok') {
        echo "Database seems consistent. No further action needed.\n";
        exit(0);
    }
} catch (Exception $e) {
    echo "PDO error: " . $e->getMessage() . "\n";
    echo "Cannot recover via PDO; will try sqlite3 CLI if available.\n";
}

// If sqlite3 CLI is installed, attempt to run .recover (requires modern sqlite3)
exec('sqlite3 --version', $out, $ret);
if ($ret === 0) {
    echo "sqlite3 CLI detected: " . implode(' ', $out) . "\n";
    echo "Attempting recovery using .recover to dump SQL and recreate DB...\n";
    $dumpFile = $backupDir . '/dump.sql';
    $cmd = "sqlite3 " . escapeshellarg($dbFile) . " \".mode insert\" \".output $dumpFile\" \".recover\"";
    // Use a simpler approach: run .dump
    $cmd = "sqlite3 " . escapeshellarg($dbFile) . " \".dump\" > " . escapeshellarg($dumpFile);
    echo "Running: $cmd\n";
    exec($cmd, $out2, $r2);
    if ($r2 === 0) {
        echo "Dump created at $dumpFile\n";
        // Recreate DB from dump
        $newDb = $backupDir . '/database_restored.sqlite';
        echo "Creating new DB at $newDb\n";
        $cmd2 = "sqlite3 " . escapeshellarg($newDb) . " < " . escapeshellarg($dumpFile);
        exec($cmd2, $out3, $r3);
        if ($r3 === 0) {
            echo "New DB created; move it back into place after checking.\n";
        } else {
            echo "Failed to create new DB (exit $r3)" . PHP_EOL;
        }
    } else {
        echo "sqlite3 dump failed (exit $r2).\n";
    }
} else {
    echo "sqlite3 CLI not found. Please install sqlite3 (or DB Browser for SQLite) and use the .recover or export features to restore DB from WAL/SHM.\n";
}

echo "Finished recovery attempt.\n";
