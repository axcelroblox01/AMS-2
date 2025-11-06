<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: MainLogIn.php");
    exit();
}
$admin = $_SESSION['name'];

include '../config.php';

// Set page title for header include
$page_title = 'Admin Dashboard - AMS';
define('INCLUDED_IN_PAGE', true);

// Handle form submit (toggle enrollment)
if (isset($_POST['toggle_enrollment'])) {
    $new_status = $_POST['toggle_enrollment'] == "1" ? "open" : "closed";
    $conn->query("UPDATE enrollment_settings SET is_open = '$new_status' WHERE id = 1");
    header("Location: admin_dash.php");
    exit();
}

// Get current enrollment status
$sql = "SELECT is_open FROM enrollment_settings WHERE id = 1";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$is_open = ($row['is_open'] === 'open');

// ✅ 1. Get current school year
$year_query = $conn->query("SELECT school_year FROM enrollments ORDER BY school_year DESC LIMIT 1");
$current_year = ($year_query && $year_query->num_rows > 0)
    ? $year_query->fetch_assoc()['school_year']
    : "N/A";

// ✅ 2. Total enrollees (approved only)
$total_query = $conn->query("
    SELECT COUNT(*) AS total
    FROM enrollments
    WHERE status = 'enrolled'
    AND school_year = '$current_year'
");
$total = $total_query->fetch_assoc()['total'] ?? 0;

// ✅ 3. Male students - from students table
$male_query = $conn->query("
    SELECT COUNT(*) AS total
    FROM students
    WHERE sex = 'Male'
");
$male = $male_query->fetch_assoc()['total'] ?? 0;

// ✅ 4. Female students - from students table
$female_query = $conn->query("
    SELECT COUNT(*) AS total
    FROM students
    WHERE sex = 'Female'
");
$female = $female_query->fetch_assoc()['total'] ?? 0;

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
                        <a class="nav-link active" href="#">
                            <i class="fas fa-user-graduate me-2"></i>Registration
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-chart-line me-2"></i>Grades
                        </a>
                        <a class="nav-link" href="Profiles.php">
                            <i class="fas fa-user-circle me-1"></i>Profiles
                        </a>
                        <a class="nav-link" href="announcement_admin.php">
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

            <!-- Content Area -->
            <div class="content-card">
                <h1>Welcome Admin, <?= htmlspecialchars($_SESSION['name']); ?></h1>
                <p>Here's an overview of the current enrollment statistics.</p>
                <div class="container mt-4">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-primary">
                        <div class="card-body">
                        <h5 class="card-title text-primary">Total Enrollees</h5>
                        <h2><?= $total ?></h2>
                        </div>
                    </div>
                    </div>

                    <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-info">
                        <div class="card-body">
                        <h5 class="card-title text-info">Male Students</h5>
                        <h2><?= $male ?></h2>
                        </div>
                    </div>
                    </div>

                    <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-danger">
                        <div class="card-body">
                        <h5 class="card-title text-danger">Female Students</h5>
                        <h2><?= $female ?></h2>
                        </div>
                    </div>
                    </div>
                </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <h4 class="mb-4">Manage Enrollment</h4>
                        
                        <!-- Enrollment Status Toggle -->
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <h5 class="card-title mb-3">Enrollment Status</h5>
                                <form method="POST" class="d-inline">
                                    <?php if ($is_open): ?>
                                        <div class="mb-3">
                                            <span class="badge bg-success fs-6 me-2">OPEN</span>
                                            <button type="submit" name="toggle_enrollment" value="0" 
                                                    class="btn btn-danger btn-sm">
                                                <i class="fas fa-times-circle me-1"></i>Close Enrollment
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <div class="mb-3">
                                            <span class="badge bg-danger fs-6 me-2">CLOSED</span>
                                            <button type="submit" name="toggle_enrollment" value="1" 
                                                    class="btn btn-success btn-sm">
                                                <i class="fas fa-check-circle me-1"></i>Open Enrollment
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

