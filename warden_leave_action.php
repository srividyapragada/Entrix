<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['leave_id'], $_POST['warden_status'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Required fields missing"
    ]);
    exit;
}

$leave_id = intval($_POST['leave_id']);
$warden_status = strtolower(trim($_POST['warden_status']));

if (!in_array($warden_status, ['approved', 'rejected'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid status"
    ]);
    exit;
}

// Check if leave exists and get student details
$check = $conn->prepare("
    SELECT l.id, l.student_id, l.reason, l.start_date, l.end_date,
           u.name as student_name, u.parent_id
    FROM leaves l
    JOIN users u ON l.student_id = u.id
    WHERE l.id = ?
");
$check->bind_param("i", $leave_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Leave not found"
    ]);
    exit;
}

$leaveData = $res->fetch_assoc();
$studentName = $leaveData['student_name'];
$parentId = $leaveData['parent_id'];
$startDate = $leaveData['start_date'];
$endDate = $leaveData['end_date'];

// Update warden decision
$stmt = $conn->prepare("
    UPDATE leaves
    SET warden_status = ?
    WHERE id = ?
");
$stmt->bind_param("si", $warden_status, $leave_id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Leave $warden_status by warden"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error"
    ]);
}
