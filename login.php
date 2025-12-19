<?php
header("Content-Type: application/json");
include 'db.php';

$response = array();

if (isset($_POST['email']) && isset($_POST['password'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];  // plain password

    // -------- Email Validation --------
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['status'] = "error";
        $response['message'] = "Invalid email format";
        echo json_encode($response);
        exit();
    }

    // -------- Check user exists --------
    $stmt = $conn->prepare("SELECT id, name, email, password, phone, user_type FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $response['status'] = "error";
        $response['message'] = "Email not found";
        echo json_encode($response);
        exit();
    }

    $user = $result->fetch_assoc();

    // -------- Password Check (plain text) --------
    if ($password === $user['password']) {

        $response['status'] = "success";
        $response['message'] = "Login successful";
        $response['user'] = array(
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email'],
            "phone" => $user['phone'],
            "user_type" => $user['user_type']
        );

    } else {
        $response['status'] = "error";
        $response['message'] = "Incorrect password";
    }

} else {
    $response['status'] = "error";
    $response['message'] = "Required fields are missing";
}

echo json_encode($response);
?>
