<?php
// get_sensor_data.php
// Ambil data sensor untuk biopond tertentu
require_once 'dbconnect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = null;
if ($id) {
    $sql = "SELECT temperature_c, humidity_pct, recorded_at FROM readings WHERE biopond_id = $id ORDER BY recorded_at DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        // Format waktu ke ISO8601 UTC
        $row['recorded_at'] = gmdate('Y-m-d\TH:i:s\Z', strtotime($row['recorded_at']));
        $data = $row;
    }
}
header('Content-Type: application/json');
echo json_encode($data);
