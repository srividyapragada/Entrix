<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['complaint_id'], $_POST['decision'])) {
    echo json_encode(['status'=>'error','message'=>'Required fields missing']);
    exit;
}

$complaint_id = intval($_POST['complaint_id']);
$decision = strtolower(trim($_POST['decision'])); // accepted / rejected
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : null;

// Validate decision
if (!in_array($decision, ['accepted', 'rejected'])) {
    echo json_encode(['status'=>'error','message'=>'Invalid decision']);
    exit;
}

// Check complaint exists
$check = $conn->prepare("SELECT warden_decision FROM complaints WHERE id = ?");
$check->bind_param("i", $complaint_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode(['status'=>'error','message'=>'Complaint not found']);
    exit;
}

$row = $res->fetch_assoc();
$current_decision = strtolower($row['warden_decision'] ?? 'pending');

// Prevent re-decision
if ($current_decision !== 'pending') {
    echo json_encode(['status'=>'error','message'=>'Warden already responded']);
    exit;
}

// Update decision
$update = $conn->prepare("
    UPDATE complaints 
    SET warden_decision = ?, warden_comment = ? 
    WHERE id = ?
");
$update->bind_param("ssi", $decision, $comment, $complaint_id);

if ($update->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Warden marked complaint as ' . $decision
    ]);
} else {
    echo json_encode(['status'=>'error','message'=>'Database error']);
}
?>
