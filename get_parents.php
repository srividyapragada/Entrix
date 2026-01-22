<?php
header("Content-Type: application/json");
include 'db.php';

// Fetch all parents
$stmt = $conn->prepare("SELECT id, name, phone FROM users WHERE user_type = 'parent' ORDER BY name ASC");
$stmt->execute();
$result = $stmt->get_result();

$parents = [];
while ($row = $result->fetch_assoc()) {
    $parents[] = [
        "id" => $row['id'],
        "name" => $row['name'],
        "phone" => $row['phone']
    ];
}

echo json_encode([
    "status" => "success",
    "parents" => $parents
]);
?>