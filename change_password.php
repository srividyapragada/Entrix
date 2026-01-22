<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['user_id'], $_POST['current_password'], $_POST['new_password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Required fields missing']);
    exit;
}

$user_id = intval($_POST['user_id']);
$current_password = $_POST['current_password'];
$new_password = $_POST['new_password'];

// Get current password from database
$check = $conn->prepare("SELECT password FROM users WHERE id = ?");
$check->bind_param("i", $user_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
    exit;
}

$row = $result->fetch_assoc();
$stored_password = $row['password'];

// Verify current password
if ($current_password !== $stored_password) {
    echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect']);
    exit;
}

// Validate new password
if (strlen($new_password) < 6) {
    echo json_encode(['status' => 'error', 'message' => 'New password must be at least 6 characters']);
    exit;
}

// Update password
$update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$update->bind_param("si", $new_password, $user_id);

if ($update->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Password updated successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to update password']);
}
?>