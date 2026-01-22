<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['parent_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Parent ID missing']);
    exit;
}

$parent_id = intval($_GET['parent_id']);

// Get ward details (assuming one ward for now, or the first one)
$studentQuery = "
    SELECT 
        u.id,
        u.name,
        u.room_number,
        h.hostel_name
    FROM users u
    LEFT JOIN hostels h ON u.hostel_id = h.id
    WHERE u.parent_id = ? AND u.user_type = 'student'
    LIMIT 1
";

$stmt = $conn->prepare($studentQuery);
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$studentResult = $stmt->get_result();

if ($studentResult->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'No ward found for this parent']);
    exit;
}

$ward = $studentResult->fetch_assoc();
$student_id = $ward['id'];

// Get latest status from security_logs
$statusQuery = "
    SELECT scan_type 
    FROM security_logs 
    WHERE student_id = ? 
    ORDER BY scanned_at DESC 
    LIMIT 1
";

$stmtStatus = $conn->prepare($statusQuery);
$stmtStatus->bind_param("i", $student_id);
$stmtStatus->execute();
$statusResult = $stmtStatus->get_result();

$statusText = "Inside Hostel"; // Default
if ($statusResult->num_rows > 0) {
    $lastLog = $statusResult->fetch_assoc();
    if (strtoupper($lastLog['scan_type']) == 'EXIT') {
        $statusText = "Outside";
    }
}

echo json_encode([
    'status' => 'success',
    'data' => [
        'name' => $ward['name'],
        'room' => $ward['room_number'],
        'hostel' => $ward['hostel_name'],
        'gate_status' => $statusText
    ]
]);
?>