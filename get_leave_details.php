<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['leave_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Leave ID missing"
    ]);
    exit;
}

$leave_id = intval($_GET['leave_id']);

$sql = "
SELECT
    l.id,
    u.name AS student_name,
    u.room_number,
    l.reason,
    l.start_date,
    l.end_date,
    l.requested_on,
    l.parent_status
FROM leaves l
JOIN users u ON u.id = l.student_id
WHERE l.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $leave_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "data" => $row
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Leave not found"
    ]);
}
