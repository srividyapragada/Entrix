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
$room_number = isset($_POST['room_number']) && !empty($_POST['room_number']) ? trim($_POST['room_number']) : '';
$hostel_name = isset($_POST['hostel_name']) && !empty($_POST['hostel_name']) ? trim($_POST['hostel_name']) : '';
$parent_id = isset($_POST['parent_id']) && !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;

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

// -------- Get hostel_id from hostel name if provided --------
$hostel_id = null;
if (!empty($hostel_name)) {
    $hostelCheck = $conn->prepare("SELECT id FROM hostels WHERE hostel_name = ?");
    $hostelCheck->bind_param("s", $hostel_name);
    $hostelCheck->execute();
    $hostelResult = $hostelCheck->get_result();
    if ($hostelResult->num_rows > 0) {
        $hostelRow = $hostelResult->fetch_assoc();
        $hostel_id = $hostelRow['id'];
    }
}

// -------- Validate parent_id if provided --------
if ($parent_id > 0) {
    $parentCheck = $conn->prepare("SELECT id FROM users WHERE id = ? AND user_type = 'parent'");
    $parentCheck->bind_param("i", $parent_id);
    $parentCheck->execute();
    $parentResult = $parentCheck->get_result();
    if ($parentResult->num_rows == 0) {
        $response['status'] = "error";
        $response['message'] = "Parent ID " . $parent_id . " not found";
        echo json_encode($response);
        exit();
    }
}

// -------- User type specific validation --------
if ($user_type === 'student') {
    if (empty($room_number) || $hostel_id === null || $parent_id == 0) {
        $response['status'] = "error";
        $response['message'] = "Students require valid hostel name, room number, and parent ID";
        echo json_encode($response);
        exit();
    }
}

// -------- Insert user into DB based on user type --------
if ($user_type === 'student') {
    // Student: all fields
    $stmt = $conn->prepare("INSERT INTO users (name, phone, email, password, user_type, room_number, hostel_id, parent_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssii", $name, $phone, $email, $password, $user_type, $room_number, $hostel_id, $parent_id);
} elseif ($user_type === 'warden' || $user_type === 'security') {
    // Warden/Security: with hostel assignment
    if ($hostel_id !== null) {
        $stmt = $conn->prepare("INSERT INTO users (name, phone, email, password, user_type, hostel_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $name, $phone, $email, $password, $user_type, $hostel_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, phone, email, password, user_type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $phone, $email, $password, $user_type);
    }
} else {
    // Parent, Admin: basic fields only
    $stmt = $conn->prepare("INSERT INTO users (name, phone, email, password, user_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $phone, $email, $password, $user_type);
}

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