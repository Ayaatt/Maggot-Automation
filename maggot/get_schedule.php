<?php
// get_schedule.php
// Ambil jadwal feeding untuk biopond tertentu
require_once 'dbconnect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$schedule = null;
if ($id) {
    $sql = "SELECT schedule_json, is_active, next_run_at FROM feed_schedules WHERE biopond_id = $id ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        $schedule = json_decode($row['schedule_json'], true);
        $schedule['is_active'] = $row['is_active'];
        $schedule['next_run_at'] = $row['next_run_at'] ? gmdate('Y-m-d\TH:i:s\Z', strtotime($row['next_run_at'])) : null;
    }
}
header('Content-Type: application/json');
echo json_encode($schedule);
