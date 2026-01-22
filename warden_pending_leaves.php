<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['warden_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Warden ID missing"
    ]);
    exit;
}

$warden_id = intval($_GET['warden_id']);

$sql = "
SELECT 
    l.id,
    u.name AS student_name,
    u.room_number,
    l.reason,
    DATE_FORMAT(l.start_date, '%d-%m-%Y') AS start_date,
    DATE_FORMAT(l.end_date, '%d-%m-%Y') AS end_date,
    l.requested_on
FROM leaves l
JOIN users u ON u.id = l.student_id
JOIN hostels h ON h.id = u.hostel_id
WHERE 
    l.parent_status = 'approved'
    AND l.warden_status = 'pending'
    AND h.warden_id = ?
ORDER BY l.requested_on DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $warden_id);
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
