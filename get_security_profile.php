<?php
header("Content-Type: application/json");
include 'db.php';

// Get user_id from request
if (!isset($_GET['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

$user_id = intval($_GET['user_id']);

// Get security user details
$sql = "SELECT id, name, email, phone FROM users WHERE id = ? AND user_type = 'security'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Security user not found"
    ]);
    exit;
}

$user = $result->fetch_assoc();

echo json_encode([
    "status" => "success",
    "data" => [
        "id" => (int) $user['id'],
        "name" => $user['name'],
        "email" => $user['email'],
        "phone" => $user['phone'] ?? ""
    ]
]);
?>