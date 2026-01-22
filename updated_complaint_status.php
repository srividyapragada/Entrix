<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['complaint_id'], $_POST['status'])) {
    echo json_encode(['status' => 'error', 'message' => 'Required fields missing']);
    exit;
}

$complaint_id = intval($_POST['complaint_id']);
$new_status = strtolower(trim($_POST['status'])); // pending, in_progress, completed

$valid = ['pending', 'in_progress', 'completed'];
if (!in_array($new_status, $valid)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid status']);
    exit;
}

// Check if complaint exists and get current status
$check = $conn->prepare("SELECT status, warden_decision FROM complaints WHERE id=?");
$check->bind_param("i", $complaint_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Complaint not found']);
    exit;
}

$row = $res->fetch_assoc();
$current_status = strtolower($row['status'] ?? 'pending');

// ✅ IMPORTANT: Prevent changing status if already completed
if ($current_status === 'completed') {
    echo json_encode(['status' => 'error', 'message' => 'Cannot change status. Request is already completed.']);
    exit;
}

// Update complaint status
$update = $conn->prepare("UPDATE complaints SET status=? WHERE id=?");
$update->bind_param("si", $new_status, $complaint_id);

if ($update->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Status updated to ' . $new_status]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}
?>