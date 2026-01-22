<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_GET['warden_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Warden ID missing"
    ]);
    exit;
}

$warden_id = intval($_GET['warden_id']);
$today = date('Y-m-d');

// 1. Get Hostel ID for this Warden
$hostel_id = 0;
$stmt = $conn->prepare("SELECT id FROM hostels WHERE warden_id = ? LIMIT 1");
$stmt->bind_param("i", $warden_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $hostel_id = $row['id'];
}
$stmt->close();

if ($hostel_id != 0) {
    // 2. Count Total Residents
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE hostel_id = ? AND user_type = 'student'");
    $stmt->bind_param("i", $hostel_id);
    $stmt->execute();
    $total_residents = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    // 3. Count Pending Leaves
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM leaves l
        JOIN users u ON u.id = l.student_id
        WHERE l.parent_status = 'approved' AND l.warden_status = 'pending' AND u.hostel_id = ?
    ");
    $stmt->bind_param("i", $hostel_id);
    $stmt->execute();
    $pending_leaves_count = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    // 4. Count Maintenance Requests
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM complaints c
        JOIN users u ON c.student_id = u.id
        WHERE u.hostel_id = ?
    ");
    $stmt->bind_param("i", $hostel_id);
    $stmt->execute();
    $maintenance_count = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    // 5. Count Students Inside Hostel (Not on leave today)
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total
        FROM users u
        WHERE u.hostel_id = ?
            AND u.user_type = 'student'
            AND u.id NOT IN (
                SELECT l.student_id 
                FROM leaves l 
                WHERE l.warden_status = 'approved'
                    AND l.start_date <= ?
                    AND l.end_date >= ?
            )
    ");
    $stmt->bind_param("iss", $hostel_id, $today, $today);
    $stmt->execute();
    $inside_hostel_count = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    // 6. Get Top 3 Pending Leaves for display
    $stmt = $conn->prepare("
        SELECT 
            l.id,
            u.name,
            u.room_number,
            DATE_FORMAT(l.start_date, '%d-%m-%Y') AS start_date,
            DATE_FORMAT(l.end_date, '%d-%m-%Y') AS end_date,
            l.requested_on
        FROM leaves l
        JOIN users u ON u.id = l.student_id
        WHERE l.parent_status = 'approved' AND l.warden_status = 'pending' AND u.hostel_id = ?
        ORDER BY l.requested_on DESC
        LIMIT 3
    ");
    $stmt->bind_param("i", $hostel_id);
    $stmt->execute();
    $leaves_result = $stmt->get_result();
    $pending_leaves_data = [];
    while ($row = $leaves_result->fetch_assoc()) {
        $pending_leaves_data[] = $row;
    }
    $stmt->close();

    // 7. Get ALL Pending Leaves (for navigation compatibility if needed)
    $stmt = $conn->prepare("
        SELECT 
            l.id,
            u.name,
            u.room_number,
            DATE_FORMAT(l.start_date, '%d-%m-%Y') AS start_date,
            DATE_FORMAT(l.end_date, '%d-%m-%Y') AS end_date,
            l.requested_on
        FROM leaves l
        JOIN users u ON u.id = l.student_id
        WHERE l.parent_status = 'approved' AND l.warden_status = 'pending' AND u.hostel_id = ?
        ORDER BY l.requested_on DESC
    ");
    $stmt->bind_param("i", $hostel_id);
    $stmt->execute();
    $all_leaves_result = $stmt->get_result();
    $all_pending_leaves_data = [];
    while ($row = $all_leaves_result->fetch_assoc()) {
        $all_pending_leaves_data[] = $row;
    }
    $stmt->close();
}


echo json_encode([
    "status" => "success",
    "stats" => [
        "total_residents" => (int) $total_residents,
        "pending_leaves_count" => (int) $pending_leaves_count,
        "maintenance_count" => (int) $maintenance_count,
        "inside_hostel_count" => (int) $inside_hostel_count
    ],
    "dashboard_leaves" => $pending_leaves_data,
    "all_pending_leaves" => $all_pending_leaves_data
]);

$conn->close();
?>