<?php
header("Content-Type: application/json");
include 'db.php';

if (isset($_POST['email'], $_POST['password'], $_POST['user_type'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $user_type = trim($_POST['user_type']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid email format"
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT id, name, email, password, phone, user_type
         FROM users
         WHERE email = ? AND user_type = ?"
    );
    $stmt->bind_param("ss", $email, $user_type);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode([
            "status" => "error",
            "message" => "User not found for selected role"
        ]);
        exit;
    }

    $user = $result->fetch_assoc();

    if ($password === $user['password']) {
        echo json_encode([
            "status" => "success",
            "message" => "Login successful",
            "user" => [
                "id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email'],
                "phone" => $user['phone'],
                "user_type" => $user['user_type']
            ]
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Incorrect password"
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Required fields are missing"
    ]);
}
