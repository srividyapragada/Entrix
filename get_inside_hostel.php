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
$today = date('Y-m-d');

// Get students in warden's hostel who are NOT on approved leave today
$sql = "
SELECT 
    u.id,
    u.name,
    u.email,
    u.room_number,
    h.hostel_name
FROM users u
JOIN hostels h ON h.id = u.hostel_id
WHERE h.warden_id = ?
    AND u.user_type = 'student'
    AND u.id NOT IN (
        SELECT l.student_id 
        FROM leaves l 
        WHERE l.warden_status = 'approved'
            AND l.start_date <= ?
            AND l.end_date >= ?
    )
ORDER BY u.room_number, u.name
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $warden_id, $today, $today);
$stmt->execute();

$result = $stmt->get_result();
$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = [
        "id" => (int) $row['id'],
        "name" => $row['name'],
        "email" => $row['email'],
        "room_number" => $row['room_number'],
        "hostel_name" => $row['hostel_name']
    ];
}

echo json_encode([
    "status" => "success",
    "total" => count($students),
    "data" => $students
]);
?>