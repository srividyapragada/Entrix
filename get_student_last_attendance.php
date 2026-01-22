<?php
header("Content-Type: application/json");
include 'db.php';

$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

if ($student_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Student ID required"]);
    exit;
}

// Get the most recent attendance record for this student
$sql = "SELECT a.attendance_date, a.status, a.marked_at, h.hostel_name 
        FROM attendance a
        LEFT JOIN hostels h ON a.hostel_id = h.id
        WHERE a.student_id = ? 
        ORDER BY a.attendance_date DESC, a.marked_at DESC 
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "data" => [
            "attendance_date" => $row['attendance_date'],
            "status" => $row['status'],
            "marked_at" => $row['marked_at'],
            "hostel_name" => $row['hostel_name']
        ]
    ]);
} else {
    echo json_encode([
        "status" => "success",
        "data" => null,
        "message" => "No attendance records found"
    ]);
}

$stmt->close();
$conn->close();
?>