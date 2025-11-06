<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: MainLogIn.php");
    exit();
}

$admin_name = $_SESSION['name'];
$admin_username = $_SESSION['username'];

include '../config.php';

// Set page title for header include
$page_title = 'Admin Profile - AMS';
define('INCLUDED_IN_PAGE', true);

// Get user data
$stmt = $conn->prepare("SELECT id, name, username, role FROM users WHERE username = ?");
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle profile update
if (isset($_POST['update_profile'])) {
    $new_name = trim($_POST['name']);
    $new_username = trim($_POST['username']);
    
    // Check if new username already exists (excluding current user)
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $check_stmt->bind_param("si", $new_username, $user['id']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $error = "Username already taken!";
    } else {
        $update_stmt = $conn->prepare("UPDATE users SET name = ?, username = ? WHERE id = ?");
        $update_stmt->bind_param("ssi", $new_name, $new_username, $user['id']);
        
        if ($update_stmt->execute()) {
            $_SESSION['accounts']['admin']['name'] = $new_name;
            $_SESSION['accounts']['admin']['username'] = $new_username;
            $success = "Profile updated successfully!";
            // Refresh user data
            $user['name'] = $new_name;
            $user['username'] = $new_username;
        } else {
            $error = "Update failed. Please try again.";
        }
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $pass_stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $pass_stmt->bind_param("i", $user['id']);
    $pass_stmt->execute();
    $pass_result = $pass_stmt->get_result();
    $pass_data = $pass_result->fetch_assoc();
    
    if (!password_verify($current_password, $pass_data['password'])) {
        $pass_error = "Current password is incorrect!";
    } elseif ($new_password !== $confirm_password) {
        $pass_error = "New passwords do not match!";
    } elseif (strlen($new_password) < 3) {
        $pass_error = "Password must be at least 3 characters!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_pass->bind_param("si", $hashed_password, $user['id']);
        
        if ($update_pass->execute()) {
            $pass_success = "Password changed successfully!";
        } else {
            $pass_error = "Password change failed. Please try again.";
        }
    }
}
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
                        <a class="nav-link" href="announcement_admin.php">
                            <i class="fas fa-bullhorn me-2"></i>Announcements
                        </a>
                        <a class="nav-link active" href="#">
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
                    <img class="me-3" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROae-9QwxvsjFG4PD_Spm2ZTPAc7VrJO66jA&s" 
                         alt="Morning Breeze Elem. School" style="width: 50px; border-radius: 50%;">
                    <h4 class="mb-0 text-white">Morning Breeze Elementary School</h4>
                </div>
                <div class="text-end text-white">
                    <p class="mb-0"><i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($admin_name); ?></p>
                    <small>(Admin)</small>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="content-card">
                <div class="row">
                    <div class="col-12">
                        <h4 class="mb-4">My Profile</h4>
                        
                        <!-- Profile Info Section -->
                        <div class="mb-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-circle fa-4x text-primary"></i>
                            </div>

                            <!-- Update Profile Form -->
                            <div class="card shadow-sm mb-4">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">
                                        <i class="fas fa-edit me-2"></i>Update Profile Information
                                    </h5>
                                    
                                    <?php if (isset($success)) { ?>
                                        <div class="alert alert-success"><?= $success ?></div>
                                    <?php } ?>
                                    <?php if (isset($error)) { ?>
                                        <div class="alert alert-danger"><?= $error ?></div>
                                    <?php } ?>

                                    <form method="POST">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">
                                                <i class="fas fa-user me-2"></i>Full Name
                                            </label>
                          <input type="text" class="form-control" id="name" name="name" 
                              value="<?= htmlspecialchars($admin_name); ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="username" class="form-label">
                                                <i class="fas fa-at me-2"></i>Username
                                            </label>
                          <input type="text" class="form-control" id="username" name="username" 
                              value="<?= htmlspecialchars($admin_username); ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-shield-alt me-2"></i>Role
                                            </label>
                                            <input type="text" class="form-control bg-light" 
                                                   value="<?= htmlspecialchars(ucfirst($user['role'])); ?>" 
                                                   disabled>
                                        </div>

                                        <button type="submit" name="update_profile" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Update Profile
                                        </button>
                                    </form>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
