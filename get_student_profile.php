<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['student_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Student ID missing']);
    exit;
}

$student_id = intval($_GET['student_id']);

// Get student details
$query = "
    SELECT 
        u.id,
        u.name,
        u.email,
        u.phone,
        u.room_number,
        h.hostel_name
    FROM users u
    LEFT JOIN hostels h ON u.hostel_id = h.id
    WHERE u.id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Student not found']);
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    'status' => 'success',
    'student' => [
        'id' => $row['id'],
        'name' => $row['name'],
        'email' => $row['email'],
        'phone' => $row['phone'],
        'room_number' => $row['room_number'],
        'hostel_name' => $row['hostel_name']
    ]
]);
?>