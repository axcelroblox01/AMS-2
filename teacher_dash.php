<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: MainLogIn.php");
    exit();
}
$teacher = $_SESSION['name'];

include '../config.php';

// Set page title for header include
$page_title = 'Teacher Dashboard - AMS';
define('INCLUDED_IN_PAGE', true);

// ✅ Check if enrollment is open or closed
$status_check = $conn->query("SELECT is_open FROM enrollment_settings WHERE id = 1");
$enrollment_status = $status_check->fetch_assoc()['is_open'];

// ✅ Fetch all sections once (for efficiency)
$sections_result = $conn->query("SELECT * FROM sections ORDER BY grade_level ASC, section_name ASC");
$sections_by_grade = [];
while ($sec = $sections_result->fetch_assoc()) {
    $sections_by_grade[$sec['grade_level']][] = $sec;
}

// ✅ Handle approval and section assignment BEFORE fetching enrollments
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['enrolled'])) {
    $enrollment_id = intval($_POST['enrollment_id']);
    $section_id = intval($_POST['section_id']);
    
    // Validate section_id is provided
    if ($section_id > 0) {
        // Start transaction for data integrity
        $conn->begin_transaction();
        
        try {
            // Update enrollment record (use lowercase 'approved' to match DB)
            $update = $conn->prepare("UPDATE enrollments SET status = 'enrolled', section_id = ? WHERE id = ?");
            $update->bind_param("ii", $section_id, $enrollment_id);
            $update->execute();

            // Get student_id from enrollment
            $student_result = $conn->query("SELECT student_id FROM enrollments WHERE id = $enrollment_id");
            $student_row = $student_result->fetch_assoc();
            $student_id = $student_row['student_id'];

            // Update student section
            $update_student = $conn->prepare("UPDATE students SET section_id = ? WHERE id = ?");
            $update_student->bind_param("ii", $section_id, $student_id);
            $update_student->execute();

            // Commit transaction
            $conn->commit();
            
            $_SESSION['success_msg'] = "✅ Enrollment approved and section assigned!";
        } catch (Exception $e) {
            // Rollback on error
            $conn->rollback();
            $_SESSION['error_msg'] = "❌ Error: " . $e->getMessage();
        }
        
        header("Location: teacher_dash.php");
        exit();
    } else {
        $_SESSION['error_msg'] = "❌ Please select a section before approving!";
        header("Location: teacher_dash.php");
        exit();
    }
}

// ✅ Fetch latest enrollments (Pending prioritized) - CASE INSENSITIVE
$query = "
    SELECT 
        e.id AS enrollment_id,
        s.id AS student_id,
        s.lrn_number,
        u.name AS student_name,
        e.grade_level,
        e.school_year,
        e.status,
        sec.section_name
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    JOIN users u ON s.user_id = u.id
    LEFT JOIN sections sec ON e.section_id = sec.section_id
    WHERE e.school_year = (
        SELECT MAX(e2.school_year)
        FROM enrollments e2
        WHERE e2.student_id = e.student_id
    )
    ORDER BY 
        CASE WHEN LOWER(e.status) = 'pending' THEN 0 ELSE 1 END,
        e.school_year DESC
";
$enrollments = $conn->query($query);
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
                        <a class="nav-link" href="teacher_sched.php">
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
                    <img class="school-logo" 
                         src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROae-9QwxvsjFG4PD_Spm2ZTPAc7VrJO66jA&s" 
                         alt="Morning Breeze Elem. School">
                    <h4>Morning Breeze Elementary School</h4>
                </div>
                <div class="user-info">
                    <p><i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($_SESSION['name']); ?></p>
                    <small>(Teacher)</small>
                </div>
            </div>

            <!-- Welcome Message -->
            <div class="container mt-5" style="text-align: center; color: #fff;">
                <h1>Welcome Teacher <?= htmlspecialchars($_SESSION['name']); ?></h1>
            </div>

            <!-- Enrollment Approvals -->
            <div class="content-card">
                <h2 class="text-center mb-4">📋 Enrollment Approval & Section Assignment</h2>

                <?php if ($enrollment_status === 'open'): ?>
                    <?php if (isset($_SESSION['success_msg'])): ?>
                        <div class="alert alert-success text-center"><?= $_SESSION['success_msg']; ?></div>
                        <?php unset($_SESSION['success_msg']); ?>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['error_msg'])): ?>
                        <div class="alert alert-danger text-center"><?= $_SESSION['error_msg']; ?></div>
                        <?php unset($_SESSION['error_msg']); ?>
                    <?php endif; ?>

                    <table class="table table-bordered table-striped">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Student Name</th>
                                <th>LRN</th>
                                <th>Grade Level</th>
                                <th>School Year</th>
                                <th>Current Section</th>
                                <th>Status</th>
                                <th>Assign Section</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <?php while ($row = $enrollments->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['student_name']); ?></td>
                                <td><?= htmlspecialchars($row['lrn_number']); ?></td>
                                <td><?= htmlspecialchars($row['grade_level']); ?></td>
                                <td><?= htmlspecialchars($row['school_year']); ?></td>
                                <td><?= htmlspecialchars($row['section_name'] ?? 'Not assigned'); ?></td>
                                <td>
                                    <?php if (strtolower($row['status']) === 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (strtolower($row['status']) === 'pending'): ?>
                                    <form method="POST" class="d-flex align-items-center justify-content-center">
                                        <input type="hidden" name="enrollment_id" value="<?= $row['enrollment_id']; ?>">

                                        <select name="section_id" class="form-select" required style="width:120px;">
                                            <option value="">-- Select --</option>
                                            <?php
                                            $grade = (int)$row['grade_level'];
                                            if ($grade > 0 && isset($sections_by_grade[$grade])) {
                                                foreach ($sections_by_grade[$grade] as $sec) {
                                                    echo "<option value='{$sec['section_id']}'>" . htmlspecialchars($sec['section_name']) . "</option>";
                                                }
                                            } else {
                                                // Show all if grade is 0 or no specific section
                                                foreach ($sections_by_grade as $grade_sections) {
                                                    foreach ($grade_sections as $sec) {
                                                        echo "<option value='{$sec['section_id']}'>" . htmlspecialchars($sec['section_name']) . "</option>";
                                                    }
                                                }
                                            }
                                            ?>
                                        </select>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (strtolower($row['status']) === 'pending'): ?>
                                        <button type="submit" name="enrolled" class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled>Approved</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        🚫 Enrollment period is currently closed. You cannot approve or assign sections.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
