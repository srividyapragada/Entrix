<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['student_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Student ID missing"
    ]);
    exit;
}

$student_id = intval($_GET['student_id']);

$sql = "
SELECT
    l.id,
    l.leave_type,
    l.reason,
    l.start_date,
    l.end_date,
    l.requested_on,
    l.parent_status,
    l.warden_status
FROM leaves l
WHERE l.student_id = ?
ORDER BY l.requested_on DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$leaves = [];
while ($row = $result->fetch_assoc()) {
    // Format dates as dd-mm-yy
    $startDate = new DateTime($row['start_date']);
    $endDate = new DateTime($row['end_date']);

    $leaves[] = [
        "id" => $row['id'],
        "leave_type" => $row['leave_type'],
        "reason" => $row['reason'],
        "start_date" => $startDate->format('M d, Y'),
        "end_date" => $endDate->format('M d, Y'),
        "requested_on" => $row['requested_on'],
        "parent_status" => $row['parent_status'],
        "warden_status" => $row['warden_status']
    ];
}

echo json_encode([
    "status" => "success",
    "leaves" => $leaves
]);
?>