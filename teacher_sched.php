<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: MainLogIn.php");
    exit();
}
$teacher = $_SESSION['name'];

include '../config.php';

// Set page title for header include
$page_title = 'Teacher Profile - AMS';
define('INCLUDED_IN_PAGE', true);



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
                        <a class="nav-link active" href="#">
                            <i class="fas fa-calendar-alt me-2"></i>Schedules
                        </a>
                        <a class="nav-link" href="teacher_messages.php">
                            <i class="fas fa-message me-2"></i>Messages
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

            <div class="schedule">
                <h1 class="mb-4" style="text-align: center; color: #fff;">Schedule Management</h1>
                <?php 
                
                ?>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="grade" class="form-label" style="color: #fff;">Select Grade Level</label>
                        <select class="form-select" id="grade" name="grade">
                            <option value="" selected disabled>Choose grade level...</option>
                            <option value="grade1">Grade 1</option>
                            <option value="grade2">Grade 2</option>
                            <option value="grade3">Grade 3</option>
                            <option value="grade4">Grade 4</option>
                            <option value="grade5">Grade 5</option>
                            <option value="grade6">Grade 6</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="section" class="form-label" style="color: #fff;">Select Section</label>
                        <select class="form-select" id="section" name="section">
                            <option value="" selected disabled>Choose section...</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                        </select>
                    </div>
                </div>

                <!-- Schedule Table -->
                <div class="table-container mt-4">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Time</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add your schedule rows here -->
                            <tr>
                                <td>7:30 - 8:30</td>
                                <td>Mathematics</td>
                                <td>English</td>
                                <td>Science</td>
                                <td>Filipino</td>
                                <td>P.E.</td>
                            </tr>
                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
