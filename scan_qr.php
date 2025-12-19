<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['qr_token'])) {
    echo json_encode(['status'=>'error','message'=>'QR token missing']);
    exit;
}

$qr = trim($_POST['qr_token']);

// Check leave
$check = $conn->prepare("SELECT id, student_id, entry_time, exit_time FROM leaves WHERE qr_token=?");
$check->bind_param("s", $qr);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode(['status'=>'error','message'=>'Invalid QR']);
    exit;
}

$data = $res->fetch_assoc();

$leave_id = $data['id'];
$student_id = $data['student_id'];
$entry_time = $data['entry_time'];
$exit_time = $data['exit_time'];


// FIRST SCAN → EXIT
if ($exit_time == NULL) {

    $update = $conn->prepare("UPDATE leaves SET exit_time=NOW() WHERE id=?");
    $update->bind_param("i", $leave_id);
    $update->execute();

    // log
    $log = $conn->prepare("INSERT INTO security_logs (leave_id, student_id, scan_type) VALUES (?,?, 'EXIT')");
    $log->bind_param("ii", $leave_id, $student_id);
    $log->execute();

    echo json_encode([
        'status'=>'success',
        'message'=>'Exit time recorded',
        'leave_id'=>$leave_id,
        'student_id'=>$student_id,
        'exit_time'=>date("Y-m-d H:i:s")
    ]);
    exit;
}


// SECOND SCAN → ENTRY
if ($entry_time == NULL) {

    $update = $conn->prepare("UPDATE leaves SET entry_time=NOW() WHERE id=?");
    $update->bind_param("i", $leave_id);
    $update->execute();

    // log
    $log = $conn->prepare("INSERT INTO security_logs (leave_id, student_id, scan_type) VALUES (?,?, 'ENTRY')");
    $log->bind_param("ii", $leave_id, $student_id);
    $log->execute();

    echo json_encode([
        'status'=>'success',
        'message'=>'Entry time recorded',
        'leave_id'=>$leave_id,
        'student_id'=>$student_id,
        'entry_time'=>date("Y-m-d H:i:s")
    ]);
    exit;
}


// Already scanned both times
echo json_encode([
    'status'=>'error',
    'message'=>'Entry and Exit already recorded'
]);
?>
