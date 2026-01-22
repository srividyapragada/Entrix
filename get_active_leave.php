<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['student_id'])) {
    echo json_encode(["status" => "error", "message" => "Student ID missing"]);
    exit;
}

$student_id = intval($_GET['student_id']);
error_log("Active leave check for student ID: " . $student_id);

// Get the latest leave request using ID to be sure
$sql = "SELECT reason, start_date, end_date, parent_status, warden_status 
        FROM leaves 
        WHERE student_id = ? 
        ORDER BY id DESC 
        LIMIT 1";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    error_log("No leave records found in DB for student ID: " . $student_id);
    echo json_encode(["status" => "success", "data" => null]);
    exit;
}

$row = $result->fetch_assoc();
error_log("Found row: " . json_encode($row));

// Calculate days remaining
$days_left = 0;
try {
    if (!empty($row['end_date']) && $row['end_date'] != '0000-00-00') {
        $today = new DateTime('today');
        $endDate = new DateTime($row['end_date']);
        if ($today <= $endDate) {
            $interval = $today->diff($endDate);
            $days_left = $interval->days + 1;
        }
    }
} catch (Exception $e) {
    $days_left = 0;
}

echo json_encode([
    "status" => "success",
    "data" => [
        "reason" => $row['reason'],
        "start_date" => $row['start_date'],
        "end_date" => $row['end_date'],
        "parent_status" => $row['parent_status'] ?: "pending",
        "warden_status" => $row['warden_status'] ?: "pending",
        "days_left" => $days_left
    ]
]);
?>