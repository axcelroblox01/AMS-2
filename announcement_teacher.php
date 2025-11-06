<?php


session_start();

// Provide page title and mark include guard so includes/header.php doesn't redirect to XAMPP root
$page_title = 'Announcements - AMS';
define('INCLUDED_IN_PAGE', true);

include '../config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header('Location: MainLogIn.php');
    exit();
}

$teacher = [
    'name' => $_SESSION['name'],
    'username' => $_SESSION['username']
];


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}   

$sql = "SELECT * FROM announcements ORDER BY created_at DESC";
$result = $conn->query($sql);     

?>

<?php include '../includes/header.php'; ?>

<!-- Sidebar -->
<div class="container-fluid">
    <div class="row">
        <div class="col-auto px-0">
            <div class="sidebar">
                <div class="d-flex flex-column h-100">
                    <h3 class="text-center mb-4">AMS</h3>
                    <div class="nav flex-column nav-pills">
                        <a class="nav-link" href="teacher_dash.php">
                            <i class="fas fa-user-graduate me-2"></i>Registration
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-chart-line me-2"></i>Grades
                        </a>
                        <a class="nav-link" href="teacher_sched.php">
                            <i class="fas fa-calendar-alt me-2"></i>Schedules
                        </a>
                        <a class="nav-link active" href="#">
                            <i class="fas fa-bullhorn me-2"></i>Announcements
                        </a>
                        <a class="nav-link" href="teacher_profile.php">
                            <i class="fas fa-user-circle me-2"></i>Profile
                        </a>
                        <a class="nav-link" href="Section.php">
                            <i class="fas fa-users me-2"></i>Sections
                        </a>
                    </div>
                    <a class="nav-link mt-auto mb-4" href="../logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Log Out
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col main-content">
            <!-- Header -->
            <div class="main-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <img class="school-logo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROae-9QwxvsjFG4PD_Spm2ZTPAc7VrJO66jA&s" 
                         alt="Morning Breeze Elem. School">
                    <h4>Morning Breeze Elementary School</h4>
                </div>
                <div class="user-info">
                    <p><i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($_SESSION['name']); ?></p>
                    <small>(Teacher)</small>
                </div>
            </div>
            <!-- Announcements Content -->
            <div class="content-card announcement">  
                <h1>Announcements</h1>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<div class='announcement'>";
                        echo "<h3>" . htmlspecialchars($row['title']) . "</h3><hr>";
                        echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
                        echo "<small>Posted on: " . $row['created_at'] . "</small>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='empty center-message'>No announcements available yet.</p>";
                }
                $conn->close();
                ?>
            </div>