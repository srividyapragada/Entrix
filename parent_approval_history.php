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

// Get leaves where this parent has already made a decision (approved or denied/rejected)
$sql = "
SELECT
    l.id,
    l.reason,
    l.start_date,
    l.end_date,
    l.parent_status,
    l.requested_on,
    u.name AS student_name
FROM leaves l
JOIN users u ON u.id = l.student_id
WHERE u.parent_id = ?
AND l.parent_status IN ('approved', 'denied', 'rejected')
ORDER BY l.requested_on DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
while ($row = $result->fetch_assoc()) {
    // Format dates
    $startDate = "";
    $decisionDate = "";

    if (!empty($row['start_date']) && $row['start_date'] != '0000-00-00') {
        $startObj = DateTime::createFromFormat('Y-m-d', $row['start_date']);
        if ($startObj) {
            $startDate = $startObj->format('d-m-Y');
        }
    }

    if (!empty($row['requested_on'])) {
        $decObj = new DateTime($row['requested_on']);
        $decisionDate = $decObj->format('d-m-Y');
    }

    $history[] = [
        "id" => $row['id'],
        "reason" => $row['reason'],
        "student_name" => $row['student_name'],
        "start_date" => $startDate,
        "parent_status" => $row['parent_status'],
        "decision_date" => $decisionDate
    ];
}

echo json_encode([
    "status" => "success",
    "data" => $history
]);
?>