<?php
// get_history.php
// Ambil data historis sensor untuk grafik
require_once 'dbconnect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$range = isset($_GET['range']) ? $_GET['range'] : 'day';
$history = [];
if ($id) {
    $where = "WHERE biopond_id = $id";
    if ($range === 'week') {
        $where .= " AND recorded_at >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 7 DAY)";
    } elseif ($range === 'month') {
        $where .= " AND recorded_at >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 MONTH)";
    } else { // default day
        $where .= " AND recorded_at >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 DAY)";
    }
    $sql = "SELECT temperature_c, humidity_pct, recorded_at FROM readings $where ORDER BY recorded_at ASC";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['recorded_at'] = gmdate('Y-m-d\TH:i:s\Z', strtotime($row['recorded_at']));
            $history[] = $row;
        }
    }
}
header('Content-Type: application/json');
echo json_encode($history);
