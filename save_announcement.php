<?php
$conn = new mysqli("localhost", "root", "", "announcements_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$title = $_POST['title'];
$content = $_POST['content'];

$stmt = $conn->prepare("INSERT INTO announcements (title, content) VALUES ($title, $content)");
$stmt->bind_param("ss", $title, $content);

if ($stmt->execute()) {
    echo "Announcement posted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>