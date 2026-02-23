<?php
session_start();
require_once '../config.php';
require_once '../auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: ../login.html');
    exit();
}

$user = $auth->getCurrentUser();

$courseId = (int)($_GET['id'] ?? 0);
$course = null;
$materials = [];
$isEnrolled = false;

if ($courseId) {
    $db = new Database();
    $conn = $db->getConnection();

    // Get course details
    $stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->bind_param("i", $courseId);
    $stmt->execute();
    $result = $stmt->get_result();
    $course = $result->fetch_assoc();

    if ($course) {
        // Check if user is enrolled
        $stmt = $conn->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
        $stmt->bind_param("ii", $user['id'], $courseId);
        $stmt->execute();
        $isEnrolled = $stmt->get_result()->num_rows > 0;

        // Get course materials
        $stmt = $conn->prepare("SELECT * FROM course_materials WHERE course_id = ? OR course_id IS NULL ORDER BY uploaded_at DESC");
        $stmt->bind_param("i", $courseId);
        $stmt->execute();
        $materials = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

if (!$course) {
    header('Location: courses.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['course_name']); ?> - Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="../index.html" class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>BSC Training</span>
                </a>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <img src="../uploads/profiles/<?php echo $user['image']; ?>" alt="<?php echo $user['name']; ?>">
                    </div>
                    <div class="user-details">
                        <h4><?php echo $user['name']; ?></h4>
                        <span><?php echo ucfirst($user['role']); ?></span>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-menu">
                <a href="index.php" class="menu-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="menu-title">Dashboard</span>
                </a>
                
                <a href="courses.php" class="menu-item active">
                    <i class="fas fa-book"></i>
                    <span class="menu-title">My Courses</span>
                </a>
                
                <a href="settings.php" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span class="menu-title">Settings</span>
                </a>
                
                <a href="../php/logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-title">Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1><?php echo htmlspecialchars($course['course_name']); ?></h1>
                <p><?php echo htmlspecialchars($course['category']); ?> • <?php echo $course['duration_hours']; ?> hours</p>
            </header>

            <div class="content-body">
                <!-- Course Info -->
                <div class="card">
                    <div class="card-header">
                        <h3>Course Overview</h3>
                    </div>
                    <div class="card-body">
                        <p><?php echo htmlspecialchars($course['description']); ?></p>
                        <div class="course-meta">
                            <span><i class="fas fa-user"></i> Instructor: <?php echo htmlspecialchars($course['instructor']); ?></span>
                            <span><i class="fas fa-dollar-sign"></i> Price: $<?php echo number_format($course['price'], 2); ?></span>
                            <span><i class="fas fa-users"></i> Enrolled: <?php echo $course['students_enrolled']; ?></span>
                            <span><i class="fas fa-star"></i> Rating: <?php echo $course['rating']; ?>/5</span>
                        </div>
                        <?php if (!$isEnrolled): ?>
                            <a href="#" class="btn btn-primary">Enroll Now</a>
                        <?php else: ?>
                            <span class="enrolled-badge">Enrolled</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Course Materials -->
                <div class="card">
                    <div class="card-header">
                        <h3>Course Materials</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($materials)): ?>
                            <p>No materials available for this course yet.</p>
                        <?php else: ?>
                            <div class="materials-list">
                                <?php foreach ($materials as $material): ?>
                                    <div class="material-item">
                                        <div class="material-icon">
                                            <i class="fas fa-file-<?php echo $material['material_type'] === 'video' ? 'video' : 'alt'; ?>"></i>
                                        </div>
                                        <div class="material-info">
                                            <h4><?php echo htmlspecialchars($material['title']); ?></h4>
                                            <p><?php echo htmlspecialchars($material['description']); ?></p>
                                        </div>
                                        <div class="material-actions">
                                            <a href="../<?php echo htmlspecialchars($material['file_url']); ?>" target="_blank" class="btn btn-primary">Download</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/main.js"></script>
</body>
</html>