<?php
$db = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');

function sumTable($db, $table, $col) {
    $stmt = $db->query("SELECT SUM(COALESCE($col, 0)) AS total FROM $table");
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    return $r ? (float)$r['total'] : 0.0;
}

$tables = [
    'knit' => 'knit_yarn_requisitions',
    'woven' => 'woven_fabric_requisitions',
];

foreach ($tables as $type => $table) {
    echo strtoupper($type) . " totals:\n";
    echo "  sample_yarn: " . number_format(sumTable($db, $table, 'sample_yarn'), 2) . "\n";
    echo "  bulk_yarn:   " . number_format(sumTable($db, $table, 'bulk_yarn'), 2) . "\n";
    echo "  req_yarn:    " . number_format(sumTable($db, $table, 'total_req_yarn'), 2) . "\n";
    echo "  no_of_style: " . number_format(sumTable($db, $table, 'no_of_style'), 0) . "\n";
    echo "\n";
}

// Combined totals
$totalSample = sumTable($db, 'knit_yarn_requisitions', 'sample_yarn') + sumTable($db, 'woven_fabric_requisitions', 'sample_yarn');
$totalBulk = sumTable($db, 'knit_yarn_requisitions', 'bulk_yarn') + sumTable($db, 'woven_fabric_requisitions', 'bulk_yarn');
$totalReq = sumTable($db, 'knit_yarn_requisitions', 'total_req_yarn') + sumTable($db, 'woven_fabric_requisitions', 'total_req_yarn');

echo "Combined totals:\n";
echo "  sample_yarn: " . number_format($totalSample, 2) . "\n";
echo "  bulk_yarn:   " . number_format($totalBulk, 2) . "\n";
echo "  req_yarn:    " . number_format($totalReq, 2) . "\n";
echo "  no_of_style: " . number_format(sumTable($db, 'knit_yarn_requisitions', 'no_of_style') + sumTable($db, 'woven_fabric_requisitions', 'no_of_style'), 0) . "\n";

?>
