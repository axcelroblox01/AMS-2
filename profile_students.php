<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: MainLogIn.php");
    exit();
}
$student = [
    'name' => $_SESSION['name'],
    'username' => $_SESSION['username']
];

include '../config.php';

$page_title = 'Student Profile - AMS';
define('INCLUDED_IN_PAGE', true);

// Handle photo upload on any POST with file
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $success = true;
    $message = '';
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 2 * 1024 * 1024; // 2MB
    if (!in_array($_FILES['photo']['type'], $allowed_types)) {
        $message = "Error: Invalid file type. Please upload a JPG, PNG, or GIF file.";
        $success = false;
    } elseif ($_FILES['photo']['size'] > $max_size) {
        $message = "Error: File size too large. Maximum size is 2MB.";
        $success = false;
    } else {
        $upload_dir = 'C:\xampp NEW\htdocs\uploads\profile_photos';
$filename = uniqid() . '_' . basename($_FILES['photo']['name']);
$filepath = $upload_dir . $filename;

if (move_uploaded_file($_FILES['photo']['tmp_name'], $filepath)) {
    $stmt = $conn->prepare("UPDATE student_profile SET photo = ? WHERE name = ?");
    $stmt->bind_param("ss", $filepath, $_SESSION['name']);
    $stmt->execute();
}
 else {
            $message = "Error uploading file.";
            $success = false;
        }
    }
    if ($success) {
        $message = "Profile updated successfully!";
    }
    if (!empty($message)) {
        echo '<div class="alert alert-' . ($success ? 'success' : 'danger') . ' alert-dismissible fade show" role="alert">'
            . htmlspecialchars($message) .
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
}


// Get current profile photo
$stmt = $conn->prepare("
    SELECT 
        sp.name, 
        sp.lrn_number, 
        sp.date_of_birth, 
        sp.nationality, 
        sp.email, 
        sp.sex, 
        sp.civil_status, 
        sp.contact_number, 
        sp.address, 
        sp.photo,
        s.grade_level,
        sec.section_name
    FROM student_profile sp
    LEFT JOIN students s ON sp.user_id = s.user_id
    LEFT JOIN sections sec ON s.section_id = sec.section_id
    WHERE sp.name = ?
");
// $stmt = $conn->prepare("SELECT name, position, date_of_birth, nationality, email, sex, civi_status, contact_number, address, photo FROM teacher_profile WHERE name = ?");
$stmt->bind_param("s", $_SESSION['name']);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $name = $row['name'];
    $lrn_number = $row['lrn_number'];
    $date_of_birth = $row['date_of_birth'];
    $nationality = $row['nationality'];
    $email = $row['email'];
    $sex = $row['sex'];
    $civil_status = $row['civil_status'];
    $contact_number = $row['contact_number'];
    $grade_level = $row['grade_level'];
    $address = $row['address'];
    $photo = $row['photo'];
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $pass_stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $pass_stmt->bind_param("s", $_SESSION['username']);
    $pass_stmt->execute();
    $pass_result = $pass_stmt->get_result();
    $pass_data = $pass_result->fetch_assoc();
    
    if (!password_verify($current_password, $pass_data['password'])) {
        $pass_error = "Current password is incorrect!";
    } elseif ($new_password !== $confirm_password) {
        $pass_error = "New passwords do not match!";
    } elseif (strlen($new_password) < 6) {
        $pass_error = "Password must be at least 6 characters!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_pass = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
        $update_pass->bind_param("ss", $hashed_password, $_SESSION['username']);
        
        if ($update_pass->execute()) {
            $pass_success = "Password changed successfully!";
        } else {
            $pass_error = "Password change failed. Please try again.";
        }
    }
} 
?>

<?php include '../includes/header.php'; ?>
<!-- <<link rel="stylesheet" href="Profilenew2.css"> -->

<!-- Sidebar -->
<div class="container-fluid">
    <div class="row">
        <div class="col-auto px-0">
            <div class="sidebar">
                <div class="d-flex flex-column h-100">
                    <h3 class="text-center mb-4">AMS</h3>
                    <div class="nav flex-column nav-pills">
                        <a class="nav-link" href="student_dash.php">
                            <i class="fas fa-user-graduate me-2"></i>Registration
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-chart-line me-2"></i>Grades
                        </a>
                        <a class="nav-link" href="schedule_student.php">
                            <i class="fas fa-calendar-alt me-2"></i>Schedules
                        </a>
                        <a class="nav-link" href="announcement.php">
                            <i class="fas fa-bullhorn me-2"></i>Announcements
                        </a>
                        <a class="nav-link active" href="#">
                            <i class="fas fa-user-circle me-2"></i>Profile
                        </a>
                        <a class="nav-link" href="message.php">
                            <i class="fas fa-message me-2"></i>Messages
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
                    <small>(Student)</small>
                </div>
            </div>

            <div class="content-card" style="margin-top: 50px;">
                <h4 class="mb-4" id="profile">Student Profile</h4>
                <?php 
                
                ?>
                
                   <!-- Student Information -->
                   <div class="form-row">
                    <div class="form-group1">
                        <label for="name">Name:</label>
                        <input type="text" class="" id="name" name="name" 
                               value="<?= htmlspecialchars($name); ?>" disabled>

                        <label for="lrn_number">LRN Number:</label>
                        <input type="text" class="" id="lrn_number" name="lrn_number" 
                               value="<?= htmlspecialchars($lrn_number); ?>" disabled>

                        <label for="grade_level">Grade Level</label>
                        <input type="text" class="" id="grade_level" name="grade_level" 
                               value="<?= htmlspecialchars($grade_level); ?>" disabled>

                        <label for="date_of_birth">Date of Birth</label>
                        <input type="text" class="" id="date_of_birth" name="date_of_birth" 
                               value="<?= htmlspecialchars($date_of_birth); ?>" disabled>
                        
                        <label for="nationality">Nationality</label>
                        <input type="text" class="" id="nationality" name="nationality" 
                               value="<?= htmlspecialchars($nationality); ?>" disabled>

                        <label for="email">Email</label>
                        <input type="text" class="" id="email" name="email" 
                               value="<?= htmlspecialchars($email); ?>" required>

                    </div>

                    <div class="form-group">
                        <div class="profile-photo-container mb-3">
                            <div class="photo-box">
                                <img 
                                id="profile-photo-preview" 
                                src="<?= !empty($photo) ? $photo : '' ?>" 
                                alt="Profile Photo"
                                >
                                <?php if (empty($photo)) : ?>
                                <span class="no-photo-text">NO PHOTO UPLOADED</span>
                                <?php endif; ?>
                            </div>
                            </div>

                        <form method="POST" enctype="multipart/form-data" id="photo-upload-form">
                            <div class="mb-3 text-center">
                                
                                <input type="file" class="d-none" id="profile-photo" name="photo" accept="image/*">
                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('profile-photo').click()">
                                    <i class="fas fa-camera me-2"></i>Upload Photo
                                </button>
                            </div>
                        </form>
                        <script>
                        // Photo upload auto-submit
                            document.getElementById('photoUpload').addEventListener('change', function() {
                                if (this.files && this.files[0]) {
                                    document.getElementById('photoForm').submit();
                                }
                            });

                        </script>

                        <label for="sex">Sex</label>
                        <input type="text" class="" id="sex" name="sex" 
                               value="<?= htmlspecialchars($sex); ?>" disabled>
                        
                        <label for="civil_status">Civil Status</label>
                        <input type="text" class="" id="civil_status" name="civil_status" 
                               value="<?= htmlspecialchars($civil_status); ?>" disabled>

                        <label for="contact_number">Contact Number</label>
                        <input type="text" class="" id="contact_number" name="contact_number" 
                               value="<?= htmlspecialchars($contact_number); ?>" required>

                        <label for="address">Address</label>
                        <input type="text" name="address" class="" id="address" value="<?= htmlspecialchars($address); ?>" disabled>
                    </div>
                    </div>
            </div>

            <!-- Change Password Form -->
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">
                                        <i class="fas fa-lock me-2"></i>Change Password
                                    </h5>
                                    
                                    <?php if (isset($pass_success)) { ?>
                                        <div class="alert alert-success"><?= $pass_success ?></div>
                                    <?php } ?>
                                    <?php if (isset($pass_error)) { ?>
                                        <div class="alert alert-danger"><?= $pass_error ?></div>
                                    <?php } ?>

                                    <form method="POST">
                                        <div class="mb-3">
                                            <label for="current_password" class="form-label">
                                                <i class="fas fa-key me-2"></i>Current Password
                                            </label>
                                            <input type="password" class="form-control" id="current_password" 
                                                   name="current_password" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="new_password" class="form-label">
                                                <i class="fas fa-lock me-2"></i>New Password
                                            </label>
                                            <input type="password" class="form-control" id="new_password" 
                                                   name="new_password" minlength="6" required>
                                            <div class="form-text">Must be at least 6 characters</div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="confirm_password" class="form-label">
                                                <i class="fas fa-check me-2"></i>Confirm New Password
                                            </label>
                                            <input type="password" class="form-control" id="confirm_password" 
                                                   name="confirm_password" minlength="6" required>
                                        </div>

                                        <button type="submit" name="change_password" class="btn btn-warning">
                                            <i class="fas fa-key me-2"></i>Change Password
                                        </button>
                                    </form>
                                </div>
                            </div>
    </div>