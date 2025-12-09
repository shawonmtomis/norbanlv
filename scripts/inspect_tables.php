<?php
$db = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$tables = ['knit_yarn_requisitions','woven_fabric_requisitions'];
foreach ($tables as $table) {
    echo "Table: $table\n";
    $stmt = $db->query("PRAGMA table_info('$table')");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $col) {
        echo $col['name'] . "\n";
    }
    echo "\n";
}
