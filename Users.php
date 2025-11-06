<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: MainLogIn.php");
    exit();
}

$admin_name = $_SESSION['name'];
$admin_username = $_SESSION['username'];

include '../config.php';

$page_title = 'Users - AMS';
define('INCLUDED_IN_PAGE', true);

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $checkUserName = $conn->query("SELECT username FROM users WHERE username = '$username' ");
    if ($checkUserName->num_rows > 0) {
        $_SESSION['register_error'] = 'Username already exists';
        $_SESSION['active_form'] = 'register';
    } else {
        $conn->query("INSERT INTO users(name, username, password, role) VALUES ('$name', '$username', '$password', '$role')");
        $_SESSION['register_success'] = 'Registration successful! You can now log in.';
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
                        <a class="nav-link" href="Profile.php">
                            <i class="fas fa-user-circle me-2"></i>My Profile
                        </a>
                        <a class="nav-link active" href="#">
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

        <div class="body">

            <div id="registerForm" class="register-form">
                <form method="POST" class="form-container">
                    <h2>Register User</h2>
                    <?php
                    if (isset($_SESSION['register_error'])) {
                        echo '<p class="error-message">' . $_SESSION['register_error'] . '</p>';
                        unset($_SESSION['register_error']);
                    }
                    if (isset($_SESSION['register_success'])) {
                        echo '<p class="success-message">' . $_SESSION['register_success'] . '</p>';
                        unset($_SESSION['register_success']);
                    }
                    ?>
                    <label for="name"><b>Name</b></label>
                    <input type="text" placeholder="Enter Full Name" name="name" required>

                    <label for="username"><b>Username</b></label>
                    <input type="text" placeholder="Enter Username" name="username" required>

                    <label for="password"><b>Password</b></label>
                    <input type="password" placeholder="Enter Password" name="password" required>

                    <label for="role"><b>Role</b></label>
                    <select name="role" required>
                        <option value="admin">Admin</option>
                        <option value="teacher">Teacher</option>
                        <option value="student">Student</option>
                    </select>

                    <button type="submit" class="btn" name="register">Register</button>
                </form>
            </div>
            <h1 class="table-title">User Management</h1>
            <?php

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'], $_POST['delete_id'])) {
                $delete_id = intval($_POST['delete_id']);
                $conn->query("DELETE FROM users WHERE id = $delete_id");
                header("Location: users.php");
                exit();
            }
                $result = $conn->query("SELECT id, name, username, role FROM users");
                    if ($result->num_rows > 0) {
                        echo "<table>";
                        echo "<tr><th>ID</th><th>Name</th><th>Username</th><th>Role</th><th>Action</th></tr>";
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                            echo "<td>" . $row['role'] . "</td>";
                            echo "<td>
                                    <form method='POST' style='display:inline;'>
                                        <input type='hidden' name='delete_id' value='" . $row['id'] . "'>
                                        <button type='submit' name='delete' style='padding: 8px 12px;
                                        background: #4facfe;
                                        border: none;
                                        color: white;
                                        border-radius: 5px;
                                        cursor: pointer;
                                        transition: 0.3s;' onclick=\"return confirm('Delete this user?');\">Delete</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                            
                        }
                        echo "</table>";
                    } else {
                        echo "<p class='center-message'>No users found.</p>";
                    }   
                    ?>
