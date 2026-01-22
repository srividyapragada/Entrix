<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

$user_id = intval($_GET['user_id']);

$sql = "SELECT name, email, phone FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "data" => [
            "name" => $row['name'],
            "email" => $row['email'],
            "phone" => $row['phone'] ?? "Not available"
        ]
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Warden not found"
    ]);
}

$conn->close();
?>