<?php
header("Content-Type: application/json");
include 'db.php';

// Read JSON input (for JSON body requests from Android)
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Fallback to $_POST if JSON is empty (for form data requests)
if (empty($data)) {
    $data = $_POST;
}

// Use student_id consistently
$student_id = isset($data['student_id']) ? intval($data['student_id']) : 0;

$start_date_raw = $data['start_date'] ?? null;
$end_date_raw = $data['end_date'] ?? null;
$reason = trim($data['reason'] ?? '');

// Validate required fields
if (empty($student_id)) {
    echo json_encode([
        "success" => false,
        "status" => "error",
        "error" => "student_id is required"
    ]);
    exit;
}

if (empty($start_date_raw) || empty($end_date_raw)) {
    echo json_encode([
        "success" => false,
        "status" => "error",
        "error" => "start_date and end_date are required"
    ]);
    exit;
}

// ✅ ACCEPT BOTH DATE FORMATS SAFELY
function convertDate($date)
{
    if (!$date)
        return null;

    // try dd-MM-yyyy
    $d = DateTime::createFromFormat('d-m-Y', $date);
    if ($d !== false) {
        return $d->format('Y-m-d');
    }

    // try yyyy-MM-dd
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if ($d !== false) {
        return $d->format('Y-m-d');
    }

    return null;
}

$start_date = convertDate($start_date_raw);
$end_date = convertDate($end_date_raw);

if (!$start_date || !$end_date) {
    echo json_encode([
        "success" => false,
        "status" => "error",
        "error" => "Invalid date format"
    ]);
    exit;
}

// Debug: Log received data
error_log("ApplyLeave - student_id: $student_id, start: $start_date, end: $end_date, reason: $reason");

$stmt = $conn->prepare("
    INSERT INTO leaves
    (student_id, start_date, end_date, reason, parent_status, warden_status, requested_on)
    VALUES (?, ?, ?, ?, 'pending', 'pending', NOW())
");

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "status" => "error",
        "error" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param(
    "isss",
    $student_id,
    $start_date,
    $end_date,
    $reason
);

if ($stmt->execute()) {
    $leave_id = $conn->insert_id;

    echo json_encode([
        "success" => true,
        "status" => "success",
        "message" => "Leave applied successfully",
        "leave_id" => $leave_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "status" => "error",
        "error" => "Database error: " . $stmt->error
    ]);
}

