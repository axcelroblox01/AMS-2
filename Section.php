<?php 

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: MainLogIn.php");
    exit();
}
$teacher = $_SESSION['name'];

include '../config.php';

// Set page title for header include
$page_title = 'Sections - AMS';
define('INCLUDED_IN_PAGE', true);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['assign_section'])) {
    $student_id = $_POST['student_id'];
    $section_id = intval($_POST['section_id']);

    // Update enrollment record to assign section
    $sql = "UPDATE enrollments 
            SET section_id = ?, status = 'approved'
            WHERE student_id = ? 
            AND school_year = (SELECT MAX(school_year) FROM enrollments WHERE student_id = ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $section_id, $student_id, $student_id);

    if ($stmt->execute()) {
        // Also update the students table
        $update_student = $conn->prepare("UPDATE students SET section_id = ? WHERE id = ?");
        $update_student->bind_param("ii", $section_id, $student_id);
        $update_student->execute();
        
        $_SESSION['success_msg'] = "✅ Student successfully assigned to section!";
        header("Location: Section.php");
        exit();
    } else {
        $_SESSION['error_msg'] = "❌ Error assigning section: " . $conn->error;
    }
}

// Get filter parameters
$filter_grade = isset($_GET['grade_level']) ? intval($_GET['grade_level']) : '';
$filter_section = isset($_GET['section_id']) ? intval($_GET['section_id']) : '';
$filter_school_year = isset($_GET['school_year']) ? $_GET['school_year'] : '';

// If no school year filter is set, default to the latest school year
if (empty($filter_school_year)) {
    $latest_year_query = $conn->query("SELECT MAX(school_year) as latest_year FROM enrollments");
    $latest_year_row = $latest_year_query->fetch_assoc();
    $filter_school_year = $latest_year_row['latest_year'];
}

// Fetch students not yet assigned to a section (for current/latest school year)
$students_query = "
    SELECT 
        s.id AS student_id, 
        u.name, 
        e.grade_level,
        e.school_year
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    JOIN users u ON s.user_id = u.id
    WHERE (e.section_id IS NULL OR e.section_id = 0)
    AND e.school_year = ?
    ORDER BY e.grade_level, u.name
";
$students_stmt = $conn->prepare($students_query);
$students_stmt->bind_param("s", $filter_school_year);
$students_stmt->execute();
$students = $students_stmt->get_result();

// Fetch available sections
$sections = $conn->query("SELECT section_id, section_name, grade_level FROM sections ORDER BY grade_level, section_name");

// Fetch all available school years for filter (from enrollments table)
$school_years_query = $conn->query("SELECT DISTINCT school_year FROM enrollments ORDER BY school_year DESC");

// Fetch sections for filter dropdown based on selected grade
$sections_filter_query = "SELECT section_id, section_name, grade_level FROM sections";

$sections_filter_query .= " ORDER BY grade_level, section_name";
$sections_filter = $conn->query($sections_filter_query);

// Fetch enrolled students based on filters
$enrolled_query = "
    SELECT 
        s.id AS student_id,
        u.name AS student_name,
        s.lrn_number,
        e.grade_level,
        sec.section_name,
        sec.section_id,
        e.school_year,
        e.status
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    JOIN users u ON s.user_id = u.id
    JOIN sections sec ON e.section_id = sec.section_id
    WHERE e.section_id IS NOT NULL
    AND e.school_year = ?
";

$params = [$filter_school_year];
$types = "s";

// Apply filters

if ($filter_section) {
    $enrolled_query .= " AND e.section_id = ?";
    $params[] = $filter_section;
    $types .= "i";
}

$enrolled_query .= " ORDER BY sec.grade_level, sec.section_name, u.name";

$enrolled_stmt = $conn->prepare($enrolled_query);
$enrolled_stmt->bind_param($types, ...$params);
$enrolled_stmt->execute();
$enrolled_students = $enrolled_stmt->get_result();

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
                        <a class="nav-link" href="teacher_messages.php">
                            <i class="fas fa-message me-2"></i>Messages
                        </a>
                        <a class="nav-link" href="teacher_profile.php">
                            <i class="fas fa-user-circle me-2"></i>Profile
                        </a>
                        <a class="nav-link active" href="Section.php">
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

            <!-- Success/Error Messages -->
            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $_SESSION['success_msg']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success_msg']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $_SESSION['error_msg']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error_msg']); ?>
            <?php endif; ?>

            <!-- Filter Card -->
            <div class="content-card3">
                <h1>Sections</h1>
                <form method="GET" action="Section.php" class="filter-form" id="filterForm">
                    <div class="filter-group">
                        <label for="school_year">School Year</label>
                        <select name="school_year" id="school_year" class="form-select" onchange="this.form.submit()">
                            <option disabled>Choose school year...</option>
                            <?php 
                            // Reset result pointer to ensure it loops properly
                            $school_years_query->data_seek(0);
                            while ($year = $school_years_query->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($year['school_year']) ?>" 
                                    <?= ($filter_school_year == $year['school_year']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($year['school_year']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="section_id">Grade & Section</label>
                        <select name="section_id" id="section_id" class="form-select" onchange="this.form.submit()">
                            <option value="">All Sections</option>
                            <?php 
                            $sections_filter->data_seek(0);
                            while ($sec = $sections_filter->fetch_assoc()): ?>
                                <option value="<?= $sec['section_id'] ?>" 
                                    <?= ($filter_section == $sec['section_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($sec['section_name']) ?> (Grade <?= htmlspecialchars($sec['grade_level']) ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                </form>
            </div>

            <!-- Students by Section -->
            <div class="content-card">
                <h2 class="text-center mb-4">
                    <i class="fas fa-users me-2"></i>Students by Section
                    <?php if ($enrolled_students && $enrolled_students->num_rows > 0): ?>
                        <span class="student-count-badge">
                            <?= $enrolled_students->num_rows ?> student(s)
                        </span>
                    <?php endif; ?>
                </h2>

                <?php if ($filter_school_year || $filter_grade || $filter_section): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Active Filters:</strong>
                        <?= htmlspecialchars($filter_school_year) ?>
                        <?php if ($filter_grade): ?>
                            | Grade <?= $filter_grade ?>
                        <?php endif; ?>
                        <?php if ($filter_section): ?>
                            <?php
                            $sec_name = $conn->query("SELECT section_name FROM sections WHERE section_id = $filter_section");
                            $sec_row = $sec_name->fetch_assoc();
                            echo " | " . htmlspecialchars($sec_row['section_name']);
                            ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($enrolled_students && $enrolled_students->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Student ID</th>
                                    <th>LRN Number</th>
                                    <th>Student Name</th>
                                    <th>Grade Level</th>
                                    <th>Section</th>
                                    <th>School Year</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $counter = 1;
                                while ($student = $enrolled_students->fetch_assoc()): 
                                ?>
                                <tr>
                                    <td class="text-center"><?= $counter++ ?></td>
                                    <td class="text-center"><?= htmlspecialchars($student['student_id']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($student['lrn_number']) ?></td>
                                    <td><?= htmlspecialchars($student['student_name']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($student['grade_level']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">
                                            <?= htmlspecialchars($student['section_name']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($student['school_year']) ?></td>
                                    <td class="text-center">
                                        <?php if (strtolower($student['status']) === 'approved'): ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><?= ucfirst($student['status']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        No students found for the selected filters.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Assign Students to Sections (Unassigned Students) -->
            <div class="content-card mt-4">
                <h2 class="text-center mb-4">
                    <i class="fas fa-user-plus me-2"></i>Assign Students to Sections
                    <small class="text-muted">(<?= htmlspecialchars($filter_school_year) ?>)</small>
                </h2>

                <?php if ($students && $students->num_rows > 0): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong><?= $students->num_rows ?></strong> student(s) need to be assigned to a section for <strong><?= htmlspecialchars($filter_school_year) ?></strong>.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Grade Level</th>
                                    <th>School Year</th>
                                    <th>Assign Section</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php while ($row = $students->fetch_assoc()): ?>
                                <tr>
                                    <form method="POST" class="d-inline">
                                        <td><?= htmlspecialchars($row['student_id']) ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['grade_level']) ?></td>
                                        <td><?= htmlspecialchars($row['school_year']) ?></td>
                                        <td>
                                            <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">
                                            <select name="section_id" class="form-select form-select-sm" required style="width:200px; display:inline-block;">
                                                <option value="">-- Select Section --</option>
                                                <?php 
                                                // Reset sections pointer
                                                $sections->data_seek(0);
                                                while ($sec = $sections->fetch_assoc()): 
                                                    // Only show sections matching the student's grade level
                                                    if ($sec['grade_level'] == $row['grade_level']):
                                                ?>
                                                    <option value="<?= $sec['section_id'] ?>">
                                                        <?= htmlspecialchars($sec['section_name']) ?>
                                                    </option>
                                                <?php 
                                                    endif;
                                                endwhile; 
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <button type="submit" name="assign_section" class="btn btn-success btn-sm">
                                                <i class="fas fa-check me-1"></i>Assign
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success text-center">
                        <i class="fas fa-check-circle me-2"></i>
                        All students have been assigned to sections for <strong><?= htmlspecialchars($filter_school_year) ?></strong>!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-submit form when school year changes
document.getElementById('school_year').addEventListener('change', function() {
    document.getElementById('filterForm').submit();
});

// Auto-submit form when grade level changes
document.getElementById('grade_level').addEventListener('change', function() {
    document.getElementById('filterForm').submit();
});
</script>
