<?php
header("Content-Type: application/json");
include 'db.php';

// Accept hostel_name OR hostel_id
$hostel_name = isset($_GET['hostel_name']) ? $_GET['hostel_name'] : "";
$hostel_id = isset($_GET['hostel_id']) ? intval($_GET['hostel_id']) : 0;
$room_number = isset($_GET['room_number']) ? $_GET['room_number'] : "";
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// If hostel_name provided, look up hostel_id
if (!empty($hostel_name) && $hostel_id <= 0) {
    $stmt = $conn->prepare("SELECT id FROM hostels WHERE hostel_name = ? LIMIT 1");
    $stmt->bind_param("s", $hostel_name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $hostel_id = intval($row['id']);
    }
    $stmt->close();
}

if ($hostel_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Hostel not found"]);
    exit;
}

// Build query - get students with their attendance status for the date
$sql = "SELECT u.id, u.name, u.room_number, 
        COALESCE(a.status, 'unmarked') as attendance_status
        FROM users u
        LEFT JOIN attendance a ON u.id = a.student_id AND a.attendance_date = ?
        WHERE u.hostel_id = ? AND u.user_type = 'student'";

$params = [$date, $hostel_id];
$types = "si";

if (!empty($room_number)) {
    $sql .= " AND u.room_number = ?";
    $params[] = $room_number;
    $types .= "s";
}

$sql .= " ORDER BY u.room_number, u.name";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = [
        "id" => intval($row['id']),
        "name" => $row['name'],
        "room_number" => $row['room_number'],
        "status" => $row['attendance_status']
    ];
}

echo json_encode([
    "status" => "success",
    "count" => count($students),
    "hostel_id" => $hostel_id,
    "data" => $students
]);

$stmt->close();
$conn->close();
?>