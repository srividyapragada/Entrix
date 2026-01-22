<?php
header("Content-Type: application/json");
include 'db.php';

// Get warden_id from request
if (!isset($_GET['warden_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Warden ID is required"
    ]);
    exit;
}

$warden_id = intval($_GET['warden_id']);

// Get all leaves for students in warden's hostel
// Using the same structure as warden_pending_leaves.php
$sql = "
SELECT 
    l.id,
    u.name AS student_name,
    u.room_number,
    h.hostel_name AS block,
    l.reason,
    DATE_FORMAT(l.start_date, '%Y-%m-%d') AS start_date,
    DATE_FORMAT(l.end_date, '%Y-%m-%d') AS end_date,
    l.parent_status,
    l.warden_status,
    l.requested_on
FROM leaves l
JOIN users u ON u.id = l.student_id
JOIN hostels h ON h.id = u.hostel_id
WHERE h.warden_id = ? AND l.parent_status = 'approved'
ORDER BY l.requested_on DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $warden_id);
$stmt->execute();

$result = $stmt->get_result();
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
        "parent_status" => $row['parent_status'] ?? "pending",
        "warden_status" => $row['warden_status'] ?? "pending"
    ];
}

echo json_encode([
    "status" => "success",
    "total" => count($leaves),
    "data" => $leaves
]);
?>