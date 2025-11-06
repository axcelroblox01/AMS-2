<?php

session_start();

include '../config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: MainLogIn.php');
    exit();
}

$admin = [
    'name' => $_SESSION['name'],
    'username' => $_SESSION['username']
];

$page_title = 'Announcements - AMS';
define('INCLUDED_IN_PAGE', true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'], $_POST['content'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $created_at = date('Y-m-d H:i:s');
    $insert_sql = "INSERT INTO announcements (title, content, created_at) VALUES ('$title', '$content', '$created_at')";
    if ($conn->query($insert_sql)) {
        
        header("Location: announcement_admin.php");
        exit();
    } else {
        echo '<script>alert("Failed to post announcement.");</script>';
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'], $_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $conn->query("DELETE FROM announcements WHERE id = $delete_id");
    header("Location: announcement_admin.php");
    exit();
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
                        <a class="nav-link" href="admin_dash.php">
                            <i class="fas fa-user-graduate me-2"></i>Registration
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-chart-line me-2"></i>Grades
                        </a>
                        <a class="nav-link" href="Profiles.php">
                            <i class="fas fa-user-circle me-1"></i>Profiles
                        </a>
                        <a class="nav-link active" href="#">
                            <i class="fas fa-bullhorn me-2"></i>Announcements
                        </a>
                        <a class="nav-link" href="Profile.php">
                            <i class="fas fa-user-circle me-2"></i>My Profile
                        </a>
                        <a class="nav-link" href="Users.php">
                            <i class="fas fa-users me-2"></i>Users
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
                    <small>(Admin)</small>
                </div>
            </div>

    <div class="content-card announcement">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Announcements</h1>
        <!-- Add Announcement Button -->
        <button class="btn btn-primary" type="button" onclick="toggleForm()">+ Add Announcement</button>
    </div>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div class='announcement'>";
            echo "<h3>" . htmlspecialchars($row['title']) . "</h3> <hr>";
            echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
            echo "<small>Posted on: " . $row['created_at'] . "</small>";
            echo "<form method='POST' style='display:inline;'>";
            echo "<input type='hidden' name='delete_id' value='" . $row['id'] . "'>";
            echo "<br><button class='btn btn-danger' type='submit' name='delete' onclick=\"return confirm('Delete this announcement?');\">Delete</button>";
            echo "</form>";
            echo "</div>";
        }
    } else {
        echo "<p class='empty center-message'>No announcements available yet.</p>";
    }
    $conn->close();
    ?>

    <!-- Hidden announcement form -->
    <div id="announcement-form">
        <form action="#" method="POST">
            <h2>New Announcement</h2>
            <label>Title:</label><br>
            <input type="text" name="title" required><br><br>

            <label>Content:</label><br>
            <textarea name="content" rows="5" required></textarea><br><br>

            <button class="btn btn-primary" type="submit" value="Post Announcement">Post Announcement</button>
            <button class="btn btn-secondary" type="button" onclick="toggleForm()">Cancel</button>
        </form>
    </div>
</div>

    
    <script>
        function toggleForm() {
        const form = document.getElementById('announcement-form');
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }
    </script>