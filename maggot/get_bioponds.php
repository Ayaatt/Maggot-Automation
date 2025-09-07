<?php
// get_bioponds.php
// Ambil daftar biopond dari database
require_once 'dbconnect.php';

$bioponds = [];
$sql = "SELECT id, name, esp32_id, location, is_active, latest_recorded_at, latest_temperature_c, latest_humidity_pct FROM bioponds ORDER BY id ASC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Format waktu ke ISO8601 UTC jika ada
        if ($row['latest_recorded_at']) {
            $row['latest_recorded_at'] = gmdate('Y-m-d\TH:i:s\Z', strtotime($row['latest_recorded_at']));
        }
        $bioponds[] = $row;
    }
}
header('Content-Type: application/json');
echo json_encode($bioponds);