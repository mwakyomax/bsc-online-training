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

// Fetch user's enrolled courses
$db = new Database();
$conn = $db->getConnection();

$enrolled_courses = [];
$result = $conn->query("SELECT c.* FROM courses c JOIN enrollments e ON c.id = e.course_id WHERE e.user_id = {$user['id']}");
if ($result) {
    $enrolled_courses = $result->fetch_all(MYSQLI_ASSOC);
}

// Fetch all available courses
$all_courses = [];
$result = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");
if ($result) {
    $all_courses = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Dashboard</title>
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
                <h1>My Courses</h1>
                <p>View your enrolled courses and browse available courses</p>
            </header>

            <div class="content-body">
                <!-- Enrolled Courses -->
                <div class="card">
                    <div class="card-header">
                        <h3>Enrolled Courses</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($enrolled_courses)): ?>
                            <p>You are not enrolled in any courses yet.</p>
                        <?php else: ?>
                            <div class="courses-grid">
                                <?php foreach ($enrolled_courses as $course): ?>
                                    <div class="course-card">
                                        <div class="course-info">
                                            <h4><?php echo htmlspecialchars($course['course_name']); ?></h4>
                                            <p><?php echo htmlspecialchars($course['description']); ?></p>
                                            <span class="category"><?php echo htmlspecialchars($course['category']); ?></span>
                                            <span class="instructor">Instructor: <?php echo htmlspecialchars($course['instructor']); ?></span>
                                        </div>
                                        <div class="course-actions">
                                            <a href="#" class="btn btn-primary">Continue Learning</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Available Courses -->
                <div class="card">
                    <div class="card-header">
                        <h3>Available Courses</h3>
                    </div>
                    <div class="card-body">
                        <div class="courses-grid">
                            <?php foreach ($all_courses as $course): ?>
                                <div class="course-card">
                                    <div class="course-info">
                                        <h4><?php echo htmlspecialchars($course['course_name']); ?></h4>
                                        <p><?php echo htmlspecialchars($course['description']); ?></p>
                                        <span class="category"><?php echo htmlspecialchars($course['category']); ?></span>
                                        <span class="instructor">Instructor: <?php echo htmlspecialchars($course['instructor']); ?></span>
                                        <span class="price">$<?php echo number_format($course['price'], 2); ?></span>
                                    </div>
                                    <div class="course-actions">
                                        <a href="#" class="btn btn-outline">View Details</a>
                                        <a href="#" class="btn btn-primary">Enroll Now</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/main.js"></script>
</body>
</html>