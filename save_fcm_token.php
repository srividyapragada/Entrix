<?php
header("Content-Type: application/json");
include 'db.php';

// Get POST data
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$fcm_token = isset($_POST['fcm_token']) ? trim($_POST['fcm_token']) : '';

if ($user_id <= 0 || empty($fcm_token)) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID and FCM token are required"
    ]);
    exit;
}

// Check if user exists
$checkStmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
$checkStmt->bind_param("i", $user_id);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
    exit;
}

// Update FCM token for user
$updateStmt = $conn->prepare("UPDATE users SET fcm_token = ? WHERE id = ?");
$updateStmt->bind_param("si", $fcm_token, $user_id);

if ($updateStmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "FCM token saved successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to save FCM token"
    ]);
}
?>