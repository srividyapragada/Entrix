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

$query = "
SELECT 
    l.id,
    l.start_date,
    l.end_date,
    l.reason,
    l.requested_on,
    u.name AS student_name,
    u.room_number
FROM leaves l
JOIN users u ON l.student_id = u.id
WHERE 
    u.parent_id = ?
    AND u.user_type = 'student'
    AND l.parent_status = 'pending'
ORDER BY l.id DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $parent_id);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    // Format dates to dd-mm-yy
    $startDate = "";
    $endDate = "";
    $requestedOn = "";

    if (!empty($row['start_date']) && $row['start_date'] != '0000-00-00') {
        $startObj = DateTime::createFromFormat('Y-m-d', $row['start_date']);
        if ($startObj) {
            $startDate = $startObj->format('d-m-Y');
        }
    }

    if (!empty($row['end_date']) && $row['end_date'] != '0000-00-00') {
        $endObj = DateTime::createFromFormat('Y-m-d', $row['end_date']);
        if ($endObj) {
            $endDate = $endObj->format('d-m-Y');
        }
    }

    if (!empty($row['requested_on'])) {
        $reqObj = new DateTime($row['requested_on']);
        $requestedOn = $reqObj->format('d-m-Y');
    }

    $data[] = [
        "id" => $row['id'],
        "student_name" => $row['student_name'],
        "room_number" => $row['room_number'],
        "start_date" => $startDate,
        "end_date" => $endDate,
        "reason" => $row['reason'],
        "requested_on" => $requestedOn
    ];
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>