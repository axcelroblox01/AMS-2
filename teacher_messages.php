<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../MainLogIn.php");
    exit();
}

$teacher = $_SESSION['name'];
$user_id = $_SESSION['id'];

include '../config.php';

// Set page title for header include
$page_title = 'Teacher Messages - AMS';
define('INCLUDED_IN_PAGE', true);

// Get selected chat partner
$chat_with = isset($_GET['user']) ? $_GET['user'] : null;

// Get current user's info
$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc();
$my_name = $user_info['name'] ?? 'You';

// Get chat partner's info
$chat_name = "Select someone";
if ($chat_with) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE id = ? AND (role = 'teacher' OR role = 'student')");
    $stmt->bind_param("i", $chat_with);
    $stmt->execute();
    $partner = $stmt->get_result()->fetch_assoc();
    $chat_name = $partner['name'] ?? "Unknown User";
}

// Handle sending a message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $msg = trim($_POST['message']);
    if (!empty($msg) && $chat_with) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $chat_with, $msg);
        $stmt->execute();
    }
}

// Fetch messages with names
$messages = [];
if ($chat_with) {
    $stmt = $conn->prepare("
        SELECT m.*, u1.name AS sender_name, u2.name AS receiver_name
        FROM messages m
        JOIN users u1 ON m.sender_id = u1.id
        JOIN users u2 ON m.receiver_id = u2.id
        WHERE (m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?)
        ORDER BY m.timestamp ASC
    ");
    $stmt->bind_param("iiii", $user_id, $chat_with, $chat_with, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = $result->fetch_all(MYSQLI_ASSOC);
}

?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="header2.css">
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
                        <a class="nav-link active" href="#">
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

            <!-- Messages Content -->
            <div class="content-card messages form-row">  
                <!-- Sidebar: user list -->
                <?php
                $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

                    // Safer version using prepared statements
                    $stmt = $conn->prepare("SELECT id, name, role FROM users WHERE id != ? AND (role = 'teacher' OR role = 'student')");
                    $stmt->bind_param("i", $_SESSION['id']);
                    $stmt->execute();
                    $users = $stmt->get_result();
                    ?>
                    <div class="user-sidebar form-group">
                        <h3>Users</h3>
                        <?php while ($u = $users->fetch_assoc()): ?>
                            <a href="teacher_messages.php?user=<?= $u['id'] ?>">
                                <?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['role']) ?>)
                            </a>
                        <?php endwhile; ?>
                    </div>

                    <!-- Chat area -->
                    <div class="chat-box form-group">
                        <div class="chat-header">Chat with <?= htmlspecialchars($chat_name) ?></div>

                        <div class="chat-messages" id="chat">
                            <?php foreach ($messages as $msg): ?>
                                <div class="message <?= $msg['sender_id'] == $user_id ? 'sent' : 'received' ?>">
                                    <strong><?= htmlspecialchars($msg['sender_name']) ?>:</strong><br>
                                    <?= htmlspecialchars($msg['message']) ?><br>
                                    <small><?= $msg['timestamp'] ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($chat_with): ?>
                        <form method="POST">
                            <input type="text" name="message" placeholder="Type a message..." required>
                            <button type="submit">Send</button>
                        </form>
                        <?php else: ?>
                            <p>Select a user to start chatting.</p>
                        <?php endif; ?>
                    </div>
            </div>
        </div>
    </div>
</div> 

<script>
// Auto-scroll to bottom
var chat = document.getElementById('chat');
if (chat) chat.scrollTop = chat.scrollHeight;
</script>