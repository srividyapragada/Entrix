<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['complaint_id'], $_POST['status'])) {
    echo json_encode(['status'=>'error','message'=>'Required fields missing']);
    exit;
}

$complaint_id = intval($_POST['complaint_id']);
$status = strtolower(trim($_POST['status'])); // pending, in_progress, completed

$valid = ['pending', 'in_progress', 'completed'];
if (!in_array($status, $valid)) {
    echo json_encode(['status'=>'error','message'=>'Invalid status']);
    exit;
}

// Check if complaint exists and accepted
$check = $conn->prepare("SELECT warden_decision FROM complaints WHERE id=?");
$check->bind_param("i", $complaint_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode(['status'=>'error','message'=>'Complaint not found']);
    exit;
}

$row = $res->fetch_assoc();

if ($row['warden_decision'] !== 'accepted') {
    echo json_encode(['status'=>'error','message'=>'Warden must accept before changing status']);
    exit;
}

// Update complaint status
$update = $conn->prepare("UPDATE complaints SET status=? WHERE id=?");
$update->bind_param("si", $status, $complaint_id);

if ($update->execute()) {
    echo json_encode(['status'=>'success','message'=>'Status updated to '.$status]);
} else {
    echo json_encode(['status'=>'error','message'=>'Database error']);
}
?>
