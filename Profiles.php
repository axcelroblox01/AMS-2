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
$page_title = 'Schedule Management - AMS';
define('INCLUDED_IN_PAGE', true);

$users_id = $_POST['users_id'];

// Check if this user already has a teacher profile
$check = $conn->prepare("SELECT id FROM teacher_profile WHERE users_id = ?");
$check->bind_param("i", $users_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<script>
        alert('⚠️ This teacher already has an existing profile!');
        window.location.href = 'Profiles.php';
    </script>";
    exit();
}


// Fetch all teacher users from the `users` table
$teachers = $conn->query("SELECT id, name, username FROM users WHERE role = 'teacher'");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $users_id = $_POST['users_id'];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $date_of_birth = $_POST['date_of_birth'];
    $sex = $_POST['sex'];
    $contact_number = $_POST['contact_number'];
    $civil_status = $_POST['civil_status'];
    $email = $_POST['email'];
    $nationality = $_POST['nationality'];
    $address = $_POST['address'];

    // Handle image upload
    $photo = null;
    if (!empty($_FILES['photo']['tmp_name'])) {
        $photo = addslashes(file_get_contents($_FILES['photo']['tmp_name']));
    }

    $sql = "INSERT INTO teacher_profile 
            (users_id, name, position, date_of_birth, Sex, contact_number, civil_status, email, nationality, photo, address)
            VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "issssssssss",
        $users_id,
        $name,
        $position,
        $date_of_birth,
        $sex,
        $contact_number,
        $civil_status,
        $email,
        $nationality,
        $photo,
        $address
    );

    if ($stmt->execute()) {
        echo "<script>alert('✅ Teacher profile created successfully!'); window.location='Profiles.php';</script>";
    } else {
        echo "❌ Error: " . $stmt->error;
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
                        <a class="nav-link active" href="#">
                            <i class="fas fa-calendar-alt me-2"></i>Profiles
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
            <div class="main-header d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <img class="me-3" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROae-9QwxvsjFG4PD_Spm2ZTPAc7VrJO66jA&s" 
                         alt="Morning Breeze Elem. School" style="width: 50px; border-radius: 50%;">
                    <h4 class="mb-0 text-white">Morning Breeze Elementary School</h4>
                </div>
                <div class="text-end text-white">
                    <p class="mb-0"><i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($_SESSION['name']); ?></p>
                    <small>(Admin)</small>
                </div>
            </div>

            <!-- Profiles Content -->
            <div class="content-card">
                <h4 class="mb-4" id="Profile">Create Teacher Profile</h4>
                    <form method="POST" enctype="multipart/form-data">

                        <!-- Load Teacher Users -->
                     <div class="form-row">
                       <div class="form-group">
                        <label>Teacher (from Users):</label>
                            <select name="users_id" required>
                                <option value="">-- Select Teacher User --</option>
                                <?php while ($user = $teachers->fetch_assoc()): ?>
                                    <option value="<?= htmlspecialchars($user['id']) ?>">
                                        <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['username']) ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        
                        <label for="name">Name:</label>
                        <input type="text" name="name" required>

                        <label for="position">Position:</label>
                        <input type="text" name="position" required>

                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" class="" id="date_of_birth" name="date_of_birth" required>

                        <label>Nationality:</label>
                            <select name="nationality" required>
                                <option value="">-- Select Nationality --</option>
                                <option value="Filipino">Filipino</option>
                                <option value="Other">Other</option>
                            </select>

                        <label for="email">Email</label>
                        <input type="text" name="email" required>

                        <label for="address">Address</label>
                        <input type="text" name="address" required>
                    </div>

                    <div class="form-group">
                        <div class="profile-photo-container mb-3">
                            <div class="photo-box">
                                <img 
                                id="profile-photo-preview" 
                                src="<?= isset($profile_photo) && !empty($profile_photo) ? $profile_photo : '' ?>" 
                                alt="Profile Photo"
                                >
                                <?php if (empty($profile_photo)) : ?>
                                <span class="no-photo-text">NO PHOTO UPLOADED</span>
                                <?php endif; ?>
                            </div>
                            </div>

                        <div class="mb-3 text-center">
                            <input type="file" class="d-none" id="profile-photo" name="profile_photo" accept="image/*">
                            <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('profile-photo').click()">
                                <i class="fas fa-camera me-2"></i>Upload Photo
                            </button>
                            <!-- <div class="form-text mt-2">Accepted formats: JPG, PNG, GIF (Max size: 2MB)</div> -->
                        </div>
                        <script>
                        document.getElementById('profile-photo').onchange = function() {
                            document.getElementById('photo-upload-form').submit();
                        };
                        </script>

                        <label>Sex:</label>
                            <select name="sex" required>
                                <option value="">-- Select Sex --</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        
                        <label>Civil Status:</label>
                            <select name="civil_status" required>
                                <option value="">-- Select Civil Status --</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Widow">Widow</option>
                            </select>

                        <label>Contact Number:</label>
                            <input type="text" name="contact_number" maxlength="15" required>

                        <button type="submit">Save Teacher Profile</button>
                    </div>
                    </div>
            </div>

        </div>
    </div>
</div>
    

