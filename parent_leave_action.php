<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['leave_id'], $_POST['parent_status'])) {
    echo json_encode(["success" => false, "message" => "Missing data"]);
    exit;
}

$leave_id = intval($_POST['leave_id']);
$parent_status = strtolower(trim($_POST['parent_status'])); // approved / rejected

// Get leave and student details
$check = $conn->prepare("
    SELECT l.id, l.student_id, l.start_date, l.end_date,
           u.name as student_name
    FROM leaves l
    JOIN users u ON l.student_id = u.id
    WHERE l.id = ?
");
$check->bind_param("i", $leave_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Leave not found"]);
    exit;
}

$leaveData = $res->fetch_assoc();
$studentId = $leaveData['student_id'];
$studentName = $leaveData['student_name'];
$startDate = $leaveData['start_date'];
$endDate = $leaveData['end_date'];

if ($parent_status == "approved") {
    $stmt = $conn->prepare("
        UPDATE leaves
        SET parent_status='approved',
            warden_status='pending'
        WHERE id=?
    ");
} else {
    $stmt = $conn->prepare("
        UPDATE leaves
        SET parent_status='rejected',
            warden_status='rejected'
        WHERE id=?
    ");
}

$stmt->bind_param("i", $leave_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
