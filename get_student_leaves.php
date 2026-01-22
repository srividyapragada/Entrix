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
    // Format dates
    $startDate = "";
    $endDate = "";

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

    // Derive leave type from reason
    $reason = $row['reason'];
    $leaveType = "Personal";
    $reasonLower = strtolower($reason);
    if (strpos($reasonLower, 'medical') !== false || strpos($reasonLower, 'sick') !== false || strpos($reasonLower, 'health') !== false || strpos($reasonLower, 'fever') !== false) {
        $leaveType = "Medical";
    } elseif (strpos($reasonLower, 'home') !== false) {
        $leaveType = "Home Visit";
    }

    $leaves[] = [
        "id" => $row['id'],
        "leave_type" => $leaveType,
        "reason" => $reason,
        "start_date" => $startDate,
        "end_date" => $endDate,
        "requested_on" => $row['requested_on'],
        "parent_status" => $row['parent_status'] ?: "pending",
        "warden_status" => $row['warden_status'] ?: "pending"
    ];
}

echo json_encode([
    "status" => "success",
    "leaves" => $leaves
]);
?>