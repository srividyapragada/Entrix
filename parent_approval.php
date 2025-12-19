<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['leave_id'], $_POST['action'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Required fields missing'
    ]);
    exit;
}

$leave_id = intval($_POST['leave_id']);
$action = strtolower(trim($_POST['action'])); // approved or rejected

if (!in_array($action, ['approved', 'rejected'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid action'
    ]);
    exit;
}

// CHECK IF leave_id EXISTS
$check = $conn->prepare("SELECT id FROM leaves WHERE id=?");
$check->bind_param("i", $leave_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Leave ID not found'
    ]);
    exit;
}

// UPDATE parent status
$stmt = $conn->prepare("UPDATE leaves SET parent_status=? WHERE id=?");
$stmt->bind_param("si", $action, $leave_id);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Parent ' . $action . ' the leave'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error'
    ]);
}
?>
