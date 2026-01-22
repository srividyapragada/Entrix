<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['qr_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'QR token missing']);
    exit;
}

$qr = trim($_POST['qr_token']);
$scan_type = isset($_POST['scan_type']) ? strtolower(trim($_POST['scan_type'])) : null;

// Get leave and student details
$check = $conn->prepare("
    SELECT l.id, l.student_id, l.entry_time, l.exit_time, l.start_date, l.end_date, l.reason,
           u.name as student_name, u.room_number, u.hostel_id,
           h.hostel_name as hostel_name
    FROM leaves l
    JOIN users u ON l.student_id = u.id
    LEFT JOIN hostels h ON u.hostel_id = h.id
    WHERE l.qr_token=?
");
$check->bind_param("s", $qr);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid QR code']);
    exit;
}

$data = $res->fetch_assoc();

$leave_id = $data['id'];
$student_id = $data['student_id'];
$entry_time = $data['entry_time'];
$exit_time = $data['exit_time'];

// If no scan_type provided, just verify and return student details
if ($scan_type == null) {
    if ($exit_time != NULL && $entry_time != NULL) {
        echo json_encode(['status' => 'error', 'message' => 'scanner was expired']);
        exit;
    }

    $status_text = "Ready";
    if ($exit_time != NULL) {
        $status_text = "Out (Awaiting Entry)";
    }

    echo json_encode([
        'status' => 'success',
        'action' => 'verify',
        'message' => 'Student verified',
        'qr_status' => $status_text,
        'leave_id' => $leave_id,
        'student_id' => $student_id,
        'student_name' => $data['student_name'],
        'room' => $data['room_number'],
        'hostel' => $data['hostel_name'],
        'start_date' => $data['start_date'],
        'end_date' => $data['end_date'],
        'reason' => $data['reason'],
        'exit_time' => $exit_time,
        'entry_time' => $entry_time
    ]);
    exit;
}

// Handle manual entry/exit selection
if ($scan_type == 'exit') {
    if ($exit_time != NULL) {
        echo json_encode(['status' => 'error', 'message' => 'scanner was expired']);
        exit;
    }
    if ($entry_time != NULL) {
        echo json_encode(['status' => 'error', 'message' => 'Cannot exit after entry has been marked']);
        exit;
    }

    $update = $conn->prepare("UPDATE leaves SET exit_time=NOW() WHERE id=?");
    $update->bind_param("i", $leave_id);
    $update->execute();

    $log = $conn->prepare("INSERT INTO security_logs (leave_id, student_id, scan_type) VALUES (?,?, 'EXIT')");
    $log->bind_param("ii", $leave_id, $student_id);
    $log->execute();

    echo json_encode([
        'status' => 'success',
        'message' => 'Exit recorded for ' . $data['student_name'],
        'leave_id' => $leave_id,
        'student_id' => $student_id,
        'exit_time' => date("Y-m-d H:i:s")
    ]);
    exit;
}

if ($scan_type == 'entry') {
    if ($exit_time == NULL) {
        echo json_encode(['status' => 'error', 'message' => 'Exit must be recorded before Entry']);
        exit;
    }
    if ($entry_time != NULL) {
        echo json_encode(['status' => 'error', 'message' => 'scanner was expired']);
        exit;
    }

    $update = $conn->prepare("UPDATE leaves SET entry_time=NOW() WHERE id=?");
    $update->bind_param("i", $leave_id);
    $update->execute();

    $log = $conn->prepare("INSERT INTO security_logs (leave_id, student_id, scan_type) VALUES (?,?, 'ENTRY')");
    $log->bind_param("ii", $leave_id, $student_id);
    $log->execute();

    echo json_encode([
        'status' => 'success',
        'message' => 'Entry recorded. scanner was expired',
        'leave_id' => $leave_id,
        'student_id' => $student_id,
        'entry_time' => date("Y-m-d H:i:s")
    ]);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid scan type']);
?>