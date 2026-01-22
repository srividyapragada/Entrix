<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['student_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Student ID missing']);
    exit;
}

$student_id = intval($_GET['student_id']);

// Get all security logs for this student
$query = "
    SELECT 
        sl.id,
        sl.leave_id,
        sl.scan_type,
        sl.scanned_at,
        l.reason as leave_reason,
        l.start_date,
        l.end_date
    FROM security_logs sl
    LEFT JOIN leaves l ON sl.leave_id = l.id
    WHERE sl.student_id = ?
    ORDER BY sl.scanned_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$entries = 0;
$exits = 0;
$records = [];

while ($row = $result->fetch_assoc()) {
    if (strtoupper($row['scan_type']) == 'ENTRY') {
        $entries++;
    } else {
        $exits++;
    }

    $records[] = [
        'id' => $row['id'],
        'leave_id' => $row['leave_id'],
        'scan_type' => $row['scan_type'],
        'scanned_at' => $row['scanned_at'],
        'leave_reason' => $row['leave_reason'],
        'start_date' => $row['start_date'],
        'end_date' => $row['end_date']
    ];
}

echo json_encode([
    'status' => 'success',
    'entries' => $entries,
    'exits' => $exits,
    'total' => $entries + $exits,
    'records' => $records
]);
?>