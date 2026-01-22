<?php
/**
 * Test script to verify FCM notification setup
 * Access this from browser: YOUR_SERVER/Entrix/test_fcm.php
 */

header("Content-Type: application/json");
include 'db.php';

$results = [];

// Test 1: Check if fcm_token column exists
$testQuery = $conn->query("SHOW COLUMNS FROM users LIKE 'fcm_token'");
$results['fcm_column_exists'] = ($testQuery->num_rows > 0);

// Test 2: Check if any user has FCM token
$tokenQuery = $conn->query("SELECT COUNT(*) as count FROM users WHERE fcm_token IS NOT NULL AND fcm_token != ''");
$row = $tokenQuery->fetch_assoc();
$results['users_with_token'] = $row['count'];

// Test 3: List users with tokens
$usersQuery = $conn->query("SELECT id, name, user_type, fcm_token FROM users WHERE fcm_token IS NOT NULL AND fcm_token != '' LIMIT 5");
$usersWithTokens = [];
while ($user = $usersQuery->fetch_assoc()) {
    $usersWithTokens[] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'type' => $user['user_type'],
        'token_preview' => substr($user['fcm_token'], 0, 20) . '...'
    ];
}
$results['users_with_tokens'] = $usersWithTokens;

// Test 4: Check if service account file exists
$serviceAccountFile = __DIR__ . '/firebase-service-account.json';
$results['service_account_exists'] = file_exists($serviceAccountFile);

// Test 5: Validate service account JSON
if (file_exists($serviceAccountFile)) {
    $json = json_decode(file_get_contents($serviceAccountFile), true);
    $results['service_account_valid'] = isset($json['project_id']) && isset($json['private_key']);
    $results['project_id'] = $json['project_id'] ?? 'NOT_FOUND';
}

// Summary
$results['status'] = 'success';
$results['message'] = $results['users_with_token'] > 0
    ? "Ready! {$results['users_with_token']} users have FCM tokens"
    : "No users have FCM tokens yet. Users need to login again.";

echo json_encode($results, JSON_PRETTY_PRINT);
?>