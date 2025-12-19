<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['student_id'], $_POST['start_date'], $_POST['end_date'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Required fields missing'
    ]);
    exit;
}

$student_id = intval($_POST['student_id']);
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

$stmt = $conn->prepare("INSERT INTO leaves (student_id,start_date,end_date,reason) VALUES (?,?,?,?)");
$stmt->bind_param("isss", $student_id, $start_date, $end_date, $reason);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Leave applied successfully',
        'leave_id' => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error'
    ]);
}
?>
