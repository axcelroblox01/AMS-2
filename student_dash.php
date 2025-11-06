<?php
session_start();
include '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: MainLogIn.php");
    exit();
}

$user_id = $_SESSION['id'];
$student_name = $_SESSION['name'];

$page_title = 'Student Dashboard - AMS';
define('INCLUDED_IN_PAGE', true);

// Check enrollment status
$setting = mysqli_query($conn, "SELECT is_open FROM enrollment_settings WHERE id=1");
$row = mysqli_fetch_assoc($setting);
$is_open = ($row['is_open'] === 'open');

// Fetch student info
$student_query = $conn->prepare("
    SELECT 
        s.id AS student_id,
        s.user_id,
        s.lrn_number,
        s.sex,
        s.grade_level,
        s.last_enrolled_sy,
        sec.section_name,
        e.status
    FROM students s
    LEFT JOIN sections sec ON s.section_id = sec.section_id
    LEFT JOIN enrollments e ON e.student_id = s.id 
        AND e.school_year = (SELECT MAX(school_year) FROM enrollments WHERE student_id = s.id)
    WHERE s.user_id = ?
");
$student_query->bind_param("i", $user_id);
$student_query->execute();
$student = $student_query->get_result()->fetch_assoc();

if (!$student) {
    die("<div style='color:red;text-align:center;'>Student record not found. Please contact the admin.</div>");
}

$student_id = $student['student_id'];
$current_grade = $student['grade_level'];
$lrn_number = $student['lrn_number'];
$sex = $student['sex'];
$section_name = $student['section_name'] ?? 'Not yet assigned';
$status = $student['status'] ?? 'Not enrolled';

// Define current school year
$year = date('Y');
$next_year = $year + 1;
$school_year = "$year-$next_year";

$message = "";

// 🧾 Handle enrollment submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['grade_level'])) {
    $grade_level = $_POST['grade_level'];
    $date_enrolled = date('Y-m-d H:i:s');
    $status = 'Pending'; // waiting for teacher approval

    // Make sure student_id and school_year exist
    if (empty($student_id) || empty($school_year)) {
        $message = "<div class='alert alert-danger text-center'>❌ Missing student information.</div>";
    } else {
        // Prevent duplicate enrollment for same year
        $check = $conn->prepare("SELECT id FROM enrollments WHERE student_id = ? AND school_year = ?");
        if (!$check) {
            die("<div class='alert alert-danger text-center'>SQL Error (check): " . $conn->error . "</div>");
        }
        $check->bind_param("is", $student_id, $school_year);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='alert alert-warning text-center'>⚠ You are already enrolled for $school_year.</div>";
        } else {
            // ✅ Define insert query first
            $sql = "INSERT INTO enrollments (student_id, school_year, grade_level, date_enrolled, status)
                    VALUES (?, ?, ?, ?, ?)";

            $insert = $conn->prepare($sql);

            // If prepare() failed, stop here
            if (!$insert) {
                die("<div class='alert alert-danger text-center'>SQL Error (insert): " . $conn->error . "</div>");
            }

           $insert->bind_param("isiss", $student_id, $school_year, $grade_level, $date_enrolled, $status);

            // Execute safely
            if ($insert->execute()) {
                // ✅ Update student info (optional extra details)
                $update = $conn->prepare("
                    UPDATE students 
                    SET grade_level = ?, last_enrolled_sy = ?
                    WHERE id = ?
                ");
                if ($update) {
                    $update->bind_param("ssi", $grade_level, $school_year, $student_id);
                    $update->execute();
                    $update->close();
                }

                $message = "<div class='alert alert-success text-center'>✅ Enrollment submitted successfully! Waiting for teacher approval.</div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>❌ Error inserting enrollment: " . htmlspecialchars($insert->error) . "</div>";
            }

            $insert->close();
        }

        $check->close();
    }
}

?>

<?php include '../includes/header.php'; ?>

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
                        <a class="nav-link" href="schedule_student.php">
                            <i class="fas fa-calendar-alt me-2"></i>Schedules
                        </a>
                        <a class="nav-link" href="announcement.php">
                            <i class="fas fa-bullhorn me-2"></i>Announcements
                        </a>
                        <a class="nav-link" href="profile_students.php">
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
            <div class="main-header">
                <div class="d-flex align-items-center">
                    <img class="school-logo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROae-9QwxvsjFG4PD_Spm2ZTPAc7VrJO66jA&s" alt="School Logo">
                    <h4>Morning Breeze Elementary School</h4>
                </div>
                <div class="user-info">
                    <p><i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($student_name); ?></p>
                    <small>(Student)</small>
                </div>
            </div>

            <div class="content-card2">
                <div class="form-row">
                    <div class="form-group">
                        <label>Student Name:</label>
                        <span><?= htmlspecialchars($student_name); ?></span>

                        <label>LRN Number:</label>
                        <span><?= htmlspecialchars($lrn_number); ?></span>

                        <label>Section:</label>
                        <span><?= htmlspecialchars($section_name); ?></span>
                    </div>
                    <div class="form-group">
                        <label>Grade Level:</label>
                        <span><?= htmlspecialchars($current_grade); ?></span>

                        <label>School Year:</label>
                        <span><?= htmlspecialchars($student['last_enrolled_sy'] ?? 'N/A'); ?></span>

                        <label>Status:</label>
                        <span><?= htmlspecialchars($status); ?></span>
                    </div>
                </div>
            </div>

            <div class="content-card" >
                <h2 class="text-center">📘 Student Enrollment Form</h2>
                <?= $message ?>

                <?php if ($is_open): ?>
                <form method="POST" style="margin-top:2rem;">
                    <div class="form-group">
                        <label>Student ID:</label>
                        <input type="text" value="<?= htmlspecialchars($student_id) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" value="<?= htmlspecialchars($student_name) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>LRN Number:</label>
                        <input type="text" value="<?= htmlspecialchars($lrn_number) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Sex:</label>
                        <input type="text" value="<?= htmlspecialchars($sex) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Grade Level:</label>
                        <?php if (empty($grade_level)): ?>
                            <select name="grade_level" required>
                                <option value="">-- Select Grade Level --</option>
                                <option value="1">Grade 1</option>
                                <option value="2">Grade 2</option>
                                <option value="3">Grade 3</option>
                                <option value="4">Grade 4</option>
                                <option value="5">Grade 5</option>
                                <option value="6">Grade 6</option>
                            </select>
                        <?php else: ?>
                            <input type="text" value="<?= htmlspecialchars($grade_level) ?>" readonly>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>School Year:</label>
                        <input type="text" value="<?= htmlspecialchars($school_year) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Section (Assigned by Teacher):</label>
                        <input type="text" value="<?= htmlspecialchars($section_name) ?>" readonly>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Enrollment</button>
                </form>
            </div>
            <?php else: ?>
                    <div class="alert alert-danger text-center mt-4">🚫 Enrollment is currently CLOSED.</div>
                <?php endif; ?>
        </div>
    </div>
</div>