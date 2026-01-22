<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['parent_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Parent ID missing']);
    exit;
}

$parent_id = intval($_GET['parent_id']);

// Get parent details
$query = "SELECT id, name, email, phone FROM users WHERE id = ? AND user_type = 'parent'";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Parent not found']);
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    'status' => 'success',
    'parent' => [
        'id' => $row['id'],
        'name' => $row['name'],
        'email' => $row['email'],
        'phone' => $row['phone']
    ]
]);
?>