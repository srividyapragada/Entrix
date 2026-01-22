<?php
header("Content-Type: application/json");
include 'db.php';

// Optional search/filter parameter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    // Search by name, email, or user_type
    $searchTerm = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT id, name, email, phone, user_type, room_number, hostel_id, created_at
         FROM users
         WHERE name LIKE ? OR email LIKE ? OR user_type LIKE ?
         ORDER BY name ASC"
    );
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
} else {
    // Get all users
    $stmt = $conn->prepare(
        "SELECT id, name, email, phone, user_type, room_number, hostel_id, created_at
         FROM users
         ORDER BY name ASC"
    );
}

$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    // Format date as dd-mm-yy
    $createdDate = "";
    if (!empty($row['created_at'])) {
        $dateObj = new DateTime($row['created_at']);
        $createdDate = $dateObj->format('d-m-Y');
    }

    $users[] = [
        "id" => $row['id'],
        "name" => $row['name'],
        "email" => $row['email'],
        "phone" => $row['phone'],
        "user_type" => $row['user_type'],
        "room_number" => $row['room_number'],
        "hostel_id" => $row['hostel_id'],
        "created_at" => $createdDate
    ];
}

echo json_encode([
    "status" => "success",
    "total" => count($users),
    "users" => $users
]);
?>