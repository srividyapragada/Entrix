<?php
/**
 * Attendance Table Migration
 * Run this file once to create the attendance table
 */

include 'db.php';

$sql = "
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `warden_id` int(11) NOT NULL,
  `hostel_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent') NOT NULL DEFAULT 'present',
  `marked_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attendance` (`student_id`, `attendance_date`),
  KEY `idx_date_hostel` (`attendance_date`, `hostel_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
";

if ($conn->query($sql) === TRUE) {
  echo json_encode([
    "status" => "success",
    "message" => "Attendance table created successfully"
  ]);
} else {
  echo json_encode([
    "status" => "error",
    "message" => "Error: " . $conn->error
  ]);
}

$conn->close();
?>