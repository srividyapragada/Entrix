<?php
header("Content-Type: application/json");
include 'db.php';

// Fetch all hostels
$stmt = $conn->prepare("SELECT id, hostel_name FROM hostels ORDER BY hostel_name ASC");
$stmt->execute();
$result = $stmt->get_result();

$hostels = [];
while ($row = $result->fetch_assoc()) {
    $hostels[] = [
        "id" => intval($row['id']),
        "hostel_name" => $row['hostel_name']
    ];
}

echo json_encode([
    "status" => "success",
    "data" => $hostels
]);

$stmt->close();
$conn->close();
?>