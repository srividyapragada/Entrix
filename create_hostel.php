<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['hostel_name'], $_POST['warden_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Required fields missing"
    ]);
    exit;
}

$hostel_name = trim($_POST['hostel_name']);
$warden_id = intval($_POST['warden_id']);

// 🔍 Check if warden exists
$check = $conn->prepare(
    "SELECT id FROM users WHERE id = ? AND user_type = 'warden'"
);
$check->bind_param("i", $warden_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid warden ID"
    ]);
    exit;
}

// 🚫 Prevent duplicate hostel
$dup = $conn->prepare(
    "SELECT id FROM hostels WHERE hostel_name = ?"
);
$dup->bind_param("s", $hostel_name);
$dup->execute();

if ($dup->get_result()->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Hostel already exists"
    ]);
    exit;
}

// ✅ Create hostel
$stmt = $conn->prepare(
    "INSERT INTO hostels (hostel_name, warden_id)
     VALUES (?, ?)"
);
$stmt->bind_param("si", $hostel_name, $warden_id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Hostel created successfully",
        "hostel_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error"
    ]);
}
