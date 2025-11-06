<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('location: MainLogin.php');
    exit();
}
$student = [
    'name' => $_SESSION['name'],
    'username' => $_SESSION['username']
];

// Get student's grade and section
$student_id = $student['id'];
$sql = "SELECT grade_level, FROM enrollment WHERE name_ = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student_details = $result->fetch_assoc();

// Get schedule for student's grade and section
$sql = "SELECT * FROM schedules 
        WHERE grade_level = ? 
        AND section = ? 
        ORDER BY time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $student_details['grade_level'], $student_details['section']);
$stmt->execute();
$schedules = $stmt->get_result();

?>

