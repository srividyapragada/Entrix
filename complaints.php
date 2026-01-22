<?php
header("Content-Type: application/json");
include 'db.php';

if (
    !isset($_POST['student_id']) ||
    !isset($_POST['category']) ||
    !isset($_POST['description'])
) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Required fields missing'
    ]);
    exit;
}

$student_id = intval($_POST['student_id']);
$category = trim($_POST['category']);
$description = trim($_POST['description']);

/* ✅ FETCH STUDENT DETAILS (HOSTEL & ROOM) AUTOMATICALLY */
$userQuery = $conn->prepare("
    SELECT u.room_number, h.hostel_name 
    FROM users u 
    LEFT JOIN hostels h ON u.hostel_id = h.id 
    WHERE u.id = ?
");
$userQuery->bind_param("i", $student_id);
$userQuery->execute();
$userResult = $userQuery->get_result();

if ($userResult->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Student not found']);
    exit;
}

$userData = $userResult->fetch_assoc();
$hostel_name = $userData['hostel_name'];
$room_number = $userData['room_number'];

if (empty($hostel_name) || empty($room_number)) {
    echo json_encode(['status' => 'error', 'message' => 'Hostel or Room not assigned to student']);
    exit;
}

/* ✅ AUTO-DETECT FLOOR FROM ROOM NUMBER */
if (!preg_match('/^\d+$/', $room_number)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid room number'
    ]);
    exit;
}

$floor = substr($room_number, 0, 1); // First digit = floor

$stmt = $conn->prepare("
    INSERT INTO complaints 
    (student_id, hostel_name, floor, room_number, category, description) 
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isssss",
    $student_id,
    $hostel_name,
    $floor,
    $room_number,
    $category,
    $description
);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Complaint submitted successfully',
        'complaint_id' => $stmt->insert_id,
        'floor' => $floor
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error'
    ]);
}
?>