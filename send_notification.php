<?php
/**
 * FCM V1 API - Send Push Notification
 * Uses Service Account for authentication (recommended by Google)
 */

header('Content-Type: application/json');
require_once 'db.php';

// ================================
// SERVICE ACCOUNT CONFIGURATION
// Place your service account JSON file in the same directory
// Download from: Firebase Console > Project Settings > Service Accounts > Generate New Private Key
// ================================
$serviceAccountFile = __DIR__ . '/firebase-service-account.json';

/**
 * Get OAuth2 Access Token from Service Account
 */
function getAccessToken($serviceAccountFile)
{
    if (!file_exists($serviceAccountFile)) {
        return ['error' => 'Service account file not found: ' . $serviceAccountFile];
    }

    $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);

    if (!$serviceAccount) {
        return ['error' => 'Invalid service account JSON'];
    }

    // Create JWT
    $header = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));

    $now = time();
    $payload = base64_encode(json_encode([
        'iss' => $serviceAccount['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => 'https://oauth2.googleapis.com/token',
        'iat' => $now,
        'exp' => $now + 3600
    ]));

    // Sign JWT
    $signatureInput = $header . '.' . $payload;
    openssl_sign($signatureInput, $signature, $serviceAccount['private_key'], 'SHA256');
    $jwt = $signatureInput . '.' . base64_encode($signature);

    // Exchange JWT for access token
    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt
        ])
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data['access_token'])) {
        return ['token' => $data['access_token']];
    }

    return ['error' => 'Failed to get access token: ' . $response];
}

/**
 * Send FCM notification using V1 API
 */
function sendFCMNotification($fcmToken, $title, $body, $data = [])
{
    global $serviceAccountFile;

    // Get service account details for project ID
    $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
    $projectId = $serviceAccount['project_id'] ?? 'entrix-ab889';

    // Get access token
    $tokenResult = getAccessToken($serviceAccountFile);
    if (isset($tokenResult['error'])) {
        return ['success' => false, 'error' => $tokenResult['error']];
    }

    $accessToken = $tokenResult['token'];

    // FCM V1 API endpoint
    $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

    // Build message
    $message = [
        'message' => [
            'token' => $fcmToken,
            'notification' => [
                'title' => $title,
                'body' => $body
            ],
            'android' => [
                'priority' => 'high',
                'notification' => [
                    'sound' => 'default',
                    'channel_id' => 'entrix_notifications'
                ]
            ]
        ]
    ];

    // Add custom data if provided
    if (!empty($data)) {
        $message['message']['data'] = $data;
    }

    // Send request
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json'
        ],
        CURLOPT_POSTFIELDS => json_encode($message)
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode === 200) {
        return ['success' => true, 'message_id' => $result['name'] ?? 'sent'];
    }

    return ['success' => false, 'error' => $result['error']['message'] ?? $response];
}

/**
 * Send notification to a user by their ID
 */
function sendNotificationToUser($userId, $title, $body, $data = [])
{
    global $conn;

    $stmt = $conn->prepare("SELECT fcm_token FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (!empty($row['fcm_token'])) {
            return sendFCMNotification($row['fcm_token'], $title, $body, $data);
        }
        return ['success' => false, 'error' => 'User has no FCM token'];
    }

    return ['success' => false, 'error' => 'User not found'];
}

// Handle direct API calls
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $userId = $input['user_id'] ?? null;
    $title = $input['title'] ?? 'Entrix Notification';
    $body = $input['body'] ?? '';
    $data = $input['data'] ?? [];

    if (!$userId) {
        echo json_encode(['success' => false, 'error' => 'user_id is required']);
        exit;
    }

    $result = sendNotificationToUser($userId, $title, $body, $data);
    echo json_encode($result);
}
?>