<?php
header("Content-Type: application/json");
include 'db.php';

$response = array();

if (
    isset($_POST['name']) &&
    isset($_POST['phone']) &&
    isset($_POST['email']) &&
    isset($_POST['password']) &&
    isset($_POST['user_type']) &&
    isset($_POST['room_number']) &&
    isset($_POST['hostel_name'])
) {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $user_type = trim($_POST['user_type']);
    $room_number = trim($_POST['room_number']);
    $hostel_name = trim($_POST['hostel_name']);

    // -------- Email Validation --------
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['status'] = "error";
        $response['message'] = "Invalid email format. Must be like name@gmail.com";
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

    if (preg_match('/^(\\d)\\1{9}$/', $phone)) {
        $response['status'] = "error";
        $response['message'] = "Invalid phone number. All digits cannot be same.";
        echo json_encode($response);
        exit();
    }

    // -------- Single error for existing email or phone --------
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $result_email = $check_email->get_result();

    $check_phone = $conn->prepare("SELECT id FROM users WHERE phone = ?");
    $check_phone->bind_param("s", $phone);
    $check_phone->execute();
    $result_phone = $check_phone->get_result();

    if ($result_email->num_rows > 0 || $result_phone->num_rows > 0) {
        $response['status'] = "error";
        $response['message'] = "Already registered";
        echo json_encode($response);
        exit();
    }

    // -------- Insert user into DB --------
    $stmt = $conn->prepare("
        INSERT INTO users (name, phone, email, password, user_type, room_number, hostel_name) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssssss", $name, $phone, $email, $password, $user_type, $room_number, $hostel_name);

    if ($stmt->execute()) {
        $response['status'] = "success";
        $response['message'] = "User registered successfully";
    } else {
        $response['status'] = "error";
        $response['message'] = "Registration failed";
    }

} else {
    $response['status'] = "error";
    $response['message'] = "Required fields are missing";
}

echo json_encode($response);
?>
