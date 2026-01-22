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
    c.id,
    c.category,
    c.description,
    c.status,
    c.created_at,
    c.warden_decision,
    c.hostel_name,
    c.floor,
    c.room_number
FROM complaints c
WHERE c.student_id = ?
ORDER BY c.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
while ($row = $result->fetch_assoc()) {
    // Format date
    $createdDate = "";
    if (!empty($row['created_at'])) {
        $dateObj = new DateTime($row['created_at']);
        $createdDate = $dateObj->format('d-m-Y');
    }

    // Determine display status
    $status = strtolower($row['status']);
    $displayStatus = "pending";
    if ($status === "completed") {
        $displayStatus = "completed";
    } elseif ($row['warden_decision'] === "accepted") {
        $displayStatus = "in_progress";
    }

    $requests[] = [
        "id" => $row['id'],
        "category" => ucfirst($row['category']),
        "description" => $row['description'],
        "status" => $displayStatus,
        "created_at" => $createdDate,
        "hostel_name" => $row['hostel_name'],
        "floor" => $row['floor'],
        "room_number" => $row['room_number']
    ];
}

echo json_encode([
    "status" => "success",
    "requests" => $requests
]);
?>