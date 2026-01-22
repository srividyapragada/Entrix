<?php
header("Content-Type: application/json");
include 'db.php';

// Accept POST with JSON body
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input['attendance']) || !is_array($input['attendance'])) {
    echo json_encode(["status" => "error", "message" => "Invalid input. Expected attendance array."]);
    exit;
}

$warden_id = isset($input['warden_id']) ? intval($input['warden_id']) : 0;
$hostel_name = isset($input['hostel_name']) ? $input['hostel_name'] : "";
$hostel_id = isset($input['hostel_id']) ? intval($input['hostel_id']) : 0;
$date = isset($input['date']) ? $input['date'] : date('Y-m-d');

// If hostel_name provided, look up hostel_id
if (!empty($hostel_name) && $hostel_id <= 0) {
    $stmt = $conn->prepare("SELECT id FROM hostels WHERE hostel_name = ? LIMIT 1");
    $stmt->bind_param("s", $hostel_name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $hostel_id = intval($row['id']);
    }
    $stmt->close();
}

if ($warden_id <= 0 || $hostel_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Warden ID and valid Hostel required"]);
    exit;
}

$attendance = $input['attendance'];
$success_count = 0;
$error_count = 0;

// Use INSERT ... ON DUPLICATE KEY UPDATE for upsert
$sql = "INSERT INTO attendance (student_id, warden_id, hostel_id, attendance_date, status) 
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            status = VALUES(status), 
            warden_id = VALUES(warden_id),
            marked_at = CURRENT_TIMESTAMP";

$stmt = $conn->prepare($sql);

foreach ($attendance as $record) {
    $student_id = intval($record['student_id']);
    $status = $record['status'] === 'present' ? 'present' : 'absent';

    $stmt->bind_param("iiiss", $student_id, $warden_id, $hostel_id, $date, $status);

    if ($stmt->execute()) {
        $success_count++;
    } else {
        $error_count++;
    }
}

$stmt->close();
$conn->close();

echo json_encode([
    "status" => "success",
    "message" => "Attendance saved",
    "saved" => $success_count,
    "errors" => $error_count
]);
?>