<?php
header("Content-Type: application/json");
include 'db.php';

$hostel_id = isset($_GET['hostel_id']) ? intval($_GET['hostel_id']) : 0;

if ($hostel_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Hostel ID required"]);
    exit;
}

$sql = "SELECT DISTINCT room_number FROM users 
        WHERE hostel_id = ? AND user_type = 'student' AND room_number IS NOT NULL
        ORDER BY room_number ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hostel_id);
$stmt->execute();
$result = $stmt->get_result();

$rooms = [];
while ($row = $result->fetch_assoc()) {
    $rooms[] = $row['room_number'];
}

echo json_encode([
    "status" => "success",
    "data" => $rooms
]);

$stmt->close();
$conn->close();
?>