<?php
header("Content-Type: application/json");
include 'db.php';

$warden_id = isset($_GET['warden_id']) ? intval($_GET['warden_id']) : 0;

if ($warden_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Warden ID required"]);
    exit;
}

// Get hostel ID and name for this warden
$stmt = $conn->prepare("SELECT id, hostel_name FROM hostels WHERE warden_id = ? LIMIT 1");
$stmt->bind_param("i", $warden_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$row = $result->fetch_assoc()) {
    echo json_encode(["status" => "error", "message" => "No hostel assigned"]);
    exit;
}

$hostel_id = $row['id'];
$hostel_name = $row['hostel_name'];
$stmt->close();

// Get all students in this hostel with their active leave status
$sql = "SELECT u.id, u.name, u.email, u.phone, u.room_number,
        (SELECT l.end_date FROM leaves l 
         WHERE l.student_id = u.id 
         AND l.warden_status = 'approved' 
         AND CURDATE() BETWEEN l.start_date AND l.end_date 
         LIMIT 1) as on_leave_until
        FROM users u 
        WHERE u.hostel_id = ? AND u.user_type = 'student'
        ORDER BY u.room_number, u.name";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hostel_id);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
$floor_counts = [];
$total_count = 0;

while ($row = $result->fetch_assoc()) {
    $room_number = $row['room_number'];
    $total_count++;

    // Determine floor from first digit of room number
    $floor = 0;
    if (!empty($room_number)) {
        $first_char = substr($room_number, 0, 1);
        if (is_numeric($first_char)) {
            $floor = intval($first_char);
        }
    }

    // Update floor count
    if (!isset($floor_counts[$floor])) {
        $floor_counts[$floor] = 0;
    }
    $floor_counts[$floor]++;

    $students[] = [
        "id" => intval($row['id']),
        "name" => $row['name'],
        "email" => $row['email'],
        "phone" => $row['phone'],
        "room_number" => $room_number,
        "floor" => $floor,
        "on_leave_until" => $row['on_leave_until']
    ];
}

// Format floor counts
$floors = [];
for ($i = 1; $i <= 5; $i++) {
    if (isset($floor_counts[$i])) {
        $floors[] = [
            "floor" => $i,
            "label" => ($i == 1 ? "First" : ($i == 2 ? "Second" : ($i == 3 ? "Third" : ($i == 4 ? "Fourth" : "Fifth")))) . " Floor",
            "count" => $floor_counts[$i]
        ];
    }
}

echo json_encode([
    "status" => "success",
    "total" => $total_count,
    "hostel_name" => $hostel_name,
    "floors" => $floors,
    "students" => $students
]);

$stmt->close();
$conn->close();
?>