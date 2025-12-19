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

// Check if leave exists & get parent_status
$check = $conn->prepare("SELECT parent_status FROM leaves WHERE id=?");
$check->bind_param("i", $leave_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Leave ID not found'
    ]);
    exit;
}

$row = $res->fetch_assoc();
$parent_status = strtolower($row['parent_status']);

// Parent must approve FIRST
if ($parent_status == 'rejected') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Parent rejected the leave. Warden cannot approve.'
    ]);
    exit;
}

if ($parent_status == 'pending') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Parent approval is pending. Warden cannot take action yet.'
    ]);
    exit;
}

// Now warden can approve or reject
$warden_status = $action;

$update = $conn->prepare("UPDATE leaves SET warden_status=? WHERE id=?");
$update->bind_param("si", $warden_status, $leave_id);

if ($update->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Warden ' . $warden_status . ' the leave'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error'
    ]);
}
?>
