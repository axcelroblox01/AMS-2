<?php
include 'config.php';

if (isset($_GET['name'])) {
    $stmt = $conn->prepare("SELECT photo FROM student_profile WHERE name = ?");
    $stmt->bind_param("s", $_GET['name']);
    $stmt->execute();
    $stmt->bind_result($photo);
    $stmt->fetch();

    header("Content-Type: image/jpeg"); 
    echo $photo; 
}
?>