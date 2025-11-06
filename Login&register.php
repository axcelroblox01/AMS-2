<?php
session_start();
require_once 'config.php';

// ===============================
// REGISTER
// ===============================
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if username already exists
    $checkUserName = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $checkUserName->bind_param("s", $username);
    $checkUserName->execute();
    $result = $checkUserName->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['register_error'] = 'Username already exists';
        $_SESSION['active_form'] = 'register';
        header("Location: MainLogin.php");
        exit();
    }

    // Insert into users
    $insertUser = $conn->prepare("INSERT INTO users (name, username, password, role) VALUES (?, ?, ?, ?)");
    $insertUser->bind_param("ssss", $name, $username, $password, $role);
    $insertUser->execute();

    // Get inserted user id
    $user_id = $conn->insert_id;

    // If role is student, also insert a blank student_profile
    if ($role === 'student') {
        $insertProfile = $conn->prepare("INSERT INTO student_profile (user_id) VALUES (?)");
        $insertProfile->bind_param("i", $user_id);
        $insertProfile->execute();
    }

    header("Location: MainLogin.php");
    exit();
}



// ===============================
// LOGIN
// ===============================
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username = '$username'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // ✅ Store session data
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // ===============================
            // AUTO-CREATE STUDENT RECORD
            // ===============================
            if ($user['role'] === 'student') {
                // Check if student already exists
                $check_student = $conn->prepare("SELECT * FROM students WHERE user_id = ?");
                $check_student->bind_param("i", $user['id']);
                $check_student->execute();
                $result_student = $check_student->get_result();

                if ($result_student->num_rows === 0) {
                    // Create new student record
                    $insert_student = $conn->prepare("INSERT INTO students (user_id) VALUES (?)");
                    $insert_student->bind_param("i", $user['id']);
                    $insert_student->execute();
                }

                // 3. Try to fetch the LRN from student_profile
                $find_lrn = $conn->prepare("SELECT lrn_number FROM student_profile WHERE user_id = ?");
                $find_lrn->bind_param("i", $user['id']);
                $find_lrn->execute();
                $result_lrn = $find_lrn->get_result();

                if ($row = $result_lrn->fetch_assoc()) {
                    $lrn_number = $row['lrn_number'];

                    // 4. Update students table to include the LRN
                    $update_lrn = $conn->prepare("UPDATE students SET lrn_number = ? WHERE user_id = ?");
                    $update_lrn->bind_param("si", $lrn_number, $user['id']);
                    $update_lrn->execute();
                }

                header("Location: student/student_dash.php");
                exit();
            }

            // ===============================
            // OTHER ROLES
            // ===============================
            if ($user['role'] === 'teacher') {
                header("Location: teachers_ams/teacher_dash.php");
                exit();
            } elseif ($user['role'] === 'admin') {
                header("Location: admin/admin_dash.php");
                exit();
            }
        }
    }

    // Invalid login
    $_SESSION['login_error'] = 'Incorrect username or password';
    $_SESSION['active_form'] = 'login';
    header("Location: MainLogin.php");
    exit();
}
?>