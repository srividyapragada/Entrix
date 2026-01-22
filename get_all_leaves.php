<?php
header("Content-Type: application/json");
include 'db.php';

// Get all leaves from database
$sql = "SELECT 
            l.id,
            l.start_date,
            l.end_date,
            l.reason,
            l.status,
            l.created_at as requested_on,
            s.name as student_name,
            s.room_number,
            h.name as block
        FROM leaves l
        JOIN students s ON l.student_id = s.id
        LEFT JOIN hostels h ON s.hostel_id = h.id
        ORDER BY l.created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => "Query failed: " . $conn->error
    ]);
    exit;
}

$leaves = [];
while ($row = $result->fetch_assoc()) {
    $leaves[] = [
        "id" => (int) $row['id'],
        "student_name" => $row['student_name'],
        "block" => $row['block'] ?? "Block",
        "room_number" => $row['room_number'],
        "reason" => $row['reason'],
        "start_date" => $row['start_date'],
        "end_date" => $row['end_date'],
        "start_time" => "09:00 AM",
        "end_time" => "06:00 PM",
        "requested_on" => $row['requested_on'],
        "status" => $row['status']
    ];
}

echo json_encode([
    "status" => "success",
    "total" => count($leaves),
    "data" => $leaves
]);
?>