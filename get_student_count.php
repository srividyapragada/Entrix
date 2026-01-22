<?php
header("Content-Type: application/json");
include 'db.php';

// Count students
$query = $conn->prepare("SELECT COUNT(*) AS total_students FROM users WHERE user_type = 'student'");
$query->execute();
$result = $query->get_result();

$data = $result->fetch_assoc();

echo json_encode([
    'status' => 'success',
    'total_students' => intval($data['total_students'])
]);
?>
