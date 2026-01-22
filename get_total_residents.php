<?php
header("Content-Type: application/json");
include 'db.php';

$warden_id = isset($_GET['warden_id']) ? intval($_GET['warden_id']) : 0;

if ($warden_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Warden ID required"]);
    exit;
}

// First get the hostel ID for this warden
$stmt = $conn->prepare("SELECT id FROM hostels WHERE warden_id = ? LIMIT 1");
$stmt->bind_param("i", $warden_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $hostel_id = $row['id'];
    $stmt->close();

    // Count students in this hostel
    $stmt2 = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE hostel_id = ? AND user_type = 'student'");
    $stmt2->bind_param("i", $hostel_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $count_row = $result2->fetch_assoc();

    echo json_encode([
        "status" => "success",
        "total_residents" => intval($count_row['total']),
        "hostel_id" => $hostel_id
    ]);

    $stmt2->close();
} else {
    echo json_encode([
        "status" => "success",
        "total_residents" => 0,
        "message" => "No hostel assigned to this warden"
    ]);
}

$conn->close();
?>