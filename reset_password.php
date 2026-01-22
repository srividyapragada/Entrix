<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

$user_id = intval($_POST['user_id']);
$default_password = isset($_POST['new_password']) ? $_POST['new_password'] : "123456";

// Check if user exists
$checkStmt = $conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
$checkStmt->bind_param("i", $user_id);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
    exit;
}

$user = $checkResult->fetch_assoc();

// Update password
$updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$updateStmt->bind_param("si", $default_password, $user_id);

if ($updateStmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Password reset successfully for " . $user['name'],
        "new_password" => $default_password
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to reset password"
    ]);
}
?>