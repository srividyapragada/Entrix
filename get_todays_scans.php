<?php
header("Content-Type: application/json");
include 'db.php';

// Get today's scans from security_logs
$query = "
    SELECT 
        sl.id,
        sl.leave_id,
        sl.student_id,
        sl.scan_type,
        sl.scanned_at,
        u.name as student_name,
        u.room_number,
        h.hostel_name
    FROM security_logs sl
    JOIN users u ON sl.student_id = u.id
    LEFT JOIN hostels h ON u.hostel_id = h.id
    WHERE DATE(sl.scanned_at) = CURDATE()
    ORDER BY sl.scanned_at DESC
";

$result = $conn->query($query);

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
        'student_id' => $row['student_id'],
        'student_name' => $row['student_name'],
        'room' => $row['room_number'],
        'hostel' => $row['hostel_name'],
        'scan_type' => $row['scan_type'],
        'scanned_at' => $row['scanned_at']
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