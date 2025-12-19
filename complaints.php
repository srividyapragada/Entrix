<?php
header("Content-Type: application/json");
include 'db.php';

if (
    !isset($_POST['student_id']) ||
    !isset($_POST['room_number']) ||
    !isset($_POST['hostel_block']) ||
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
$room_number = trim($_POST['room_number']);
$hostel_block = trim($_POST['hostel_block']);
$category = trim($_POST['category']);
$description = trim($_POST['description']);

// Insert complaint
$stmt = $conn->prepare("
    INSERT INTO complaints 
    (student_id, room_number, hostel_block, category, description) 
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("issss", $student_id, $room_number, $hostel_block, $category, $description);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Complaint submitted successfully',
        'complaint_id' => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error'
    ]);
}
?>
