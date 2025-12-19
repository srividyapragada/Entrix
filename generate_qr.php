<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['leave_id'])) {
    echo json_encode(['status'=>'error','message'=>'leave_id missing']);
    exit;
}

$leave_id = intval($_POST['leave_id']);

// Check warden approved
$check = $conn->prepare("SELECT student_id, warden_status FROM leaves WHERE id=?");
$check->bind_param("i", $leave_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode(['status'=>'error','message'=>'Leave ID not found']);
    exit;
}

$data = $res->fetch_assoc();
$student_id = $data['student_id'];
$warden_status = strtolower($data['warden_status']);

if ($warden_status !== 'approved') {
    echo json_encode(['status'=>'error','message'=>'Warden has not approved yet']);
    exit;
}

// Generate QR token
$token = bin2hex(random_bytes(10));

// Update QR token in DB
$up = $conn->prepare("UPDATE leaves SET qr_token=?, qr_generated_at=NOW() WHERE id=?");
$up->bind_param("si", $token, $leave_id);
$up->execute();

echo json_encode([
    'status'=>'success',
    'message'=>'QR generated',
    'leave_id'=>$leave_id,
    'student_id'=>$student_id,
    'qr_token'=>$token
]);
?>
