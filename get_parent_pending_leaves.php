<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['parent_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Parent ID missing"
    ]);
    exit;
}

$parent_id = intval($_GET['parent_id']);

$sql = "
SELECT 
    l.id,
    u.name AS student_name,
    u.room_number,
    l.reason,
    DATE_FORMAT(l.start_date, '%d-%m-%Y') AS start_date,
    DATE_FORMAT(l.end_date, '%d-%m-%Y') AS end_date
FROM leaves l
JOIN users u ON u.id = l.student_id
WHERE 
    u.parent_id = ?
    AND u.user_type = 'student'
    AND l.parent_status = 'pending'
ORDER BY l.requested_on DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $parent_id);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
