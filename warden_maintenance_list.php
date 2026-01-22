<?php
header("Content-Type: application/json");
include 'db.php';

// Get all maintenance complaints (optionally filter by hostel for warden)
$warden_id = isset($_GET['warden_id']) ? intval($_GET['warden_id']) : 0;

// If warden_id provided, filter by warden's hostel, else show all
if ($warden_id > 0) {
    // Get warden's hostel first
    $hostelQuery = $conn->prepare("SELECT id, hostel_name FROM hostels WHERE warden_id = ? LIMIT 1");
    $hostelQuery->bind_param("i", $warden_id);
    $hostelQuery->execute();
    $hostelResult = $hostelQuery->get_result();

    if ($hostelResult->num_rows > 0) {
        $hostel = $hostelResult->fetch_assoc();
        $hostel_id = $hostel['id'];

        // Get complaints from students in this hostel
        $sql = "
            SELECT 
                c.id,
                c.category,
                c.description,
                c.status,
                c.created_at,
                c.room_number,
                u.name as student_name
            FROM complaints c
            JOIN users u ON c.student_id = u.id
            WHERE u.hostel_id = ?
            ORDER BY c.created_at DESC
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $hostel_id);
    } else {
        // No hostel assigned to warden, return empty
        echo json_encode(['status' => 'success', 'data' => []]);
        exit;
    }
} else {
    // No warden_id, get ALL complaints
    $sql = "
        SELECT 
            c.id,
            c.category,
            c.description,
            c.status,
            c.created_at,
            c.room_number,
            u.name as student_name
        FROM complaints c
        JOIN users u ON c.student_id = u.id
        ORDER BY c.created_at DESC
    ";

    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id' => $row['id'],
        'category' => ucfirst($row['category']),
        'description' => $row['description'],
        'status' => $row['status'] ?? 'pending',
        'room_number' => $row['room_number'],
        'student_name' => $row['student_name'],
        'created_at' => $row['created_at']
    ];
}

echo json_encode([
    'status' => 'success',
    'data' => $data
]);
?>