<?php
header("Content-Type: application/json");
include 'db.php';

$response = array();

// Required fields for all user types
if (
    !isset($_POST['name']) ||
    !isset($_POST['phone']) ||
    !isset($_POST['email']) ||
    !isset($_POST['password']) ||
    !isset($_POST['user_type'])
) {
    $response['status'] = "error";
    $response['message'] = "Required fields are missing";
    echo json_encode($response);
    exit();
}

$name = trim($_POST['name']);
$phone = trim($_POST['phone']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$user_type = trim($_POST['user_type']);

// Optional fields based on user type
$room_number = isset($_POST['room_number']) && !empty($_POST['room_number']) ? trim($_POST['room_number']) : null;
$hostel_id = isset($_POST['hostel_id']) && $_POST['hostel_id'] != '0' ? intval($_POST['hostel_id']) : null;
$parent_id = isset($_POST['parent_id']) && $_POST['parent_id'] != '0' ? intval($_POST['parent_id']) : null;

// -------- Email Validation --------
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['status'] = "error";
    $response['message'] = "Invalid email format";
    echo json_encode($response);
    exit();
}

// -------- Phone Validation --------
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $response['status'] = "error";
    $response['message'] = "Invalid phone number. Must be exactly 10 digits.";
    echo json_encode($response);
    exit();
}

// -------- Check if email or phone already exists --------
$check = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
$check->bind_param("ss", $email, $phone);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $response['status'] = "error";
    $response['message'] = "Email or phone already registered";
    echo json_encode($response);
    exit();
}

// -------- User type specific validation --------
if ($user_type === 'student') {
    if (empty($room_number) || empty($hostel_id) || empty($parent_id)) {
        $response['status'] = "error";
        $response['message'] = "Students require hostel, room number, and parent ID";
        echo json_encode($response);
        exit();
    }
}

// -------- Insert user into DB --------
// Use direct query with NULL values properly handled
$room_number_sql = $room_number !== null ? "'$room_number'" : "NULL";
$hostel_id_sql = $hostel_id !== null ? $hostel_id : "NULL";
$parent_id_sql = $parent_id !== null ? $parent_id : "NULL";

$sql = "INSERT INTO users (name, phone, email, password, user_type, room_number, hostel_id, parent_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

// Handle null values properly
$stmt->bind_param(
    "ssssssis",
    $name,
    $phone,
    $email,
    $password,
    $user_type,
    $room_number,
    $hostel_id,
    $parent_id
);

if ($stmt->execute()) {
    $new_user_id = $conn->insert_id;
    $response['status'] = "success";
    $response['message'] = ucfirst($user_type) . " created successfully";
    $response['user_id'] = $new_user_id;
} else {
    $response['status'] = "error";
    $response['message'] = "Failed to create user: " . $conn->error;
}

echo json_encode($response);
?>