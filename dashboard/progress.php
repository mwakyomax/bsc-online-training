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

// Fetch user's enrolled courses with progress (placeholder)
$db = new Database();
$conn = $db->getConnection();

$enrolled_courses = [];
$result = $conn->query("SELECT c.*, e.enrolled_at FROM courses c JOIN enrollments e ON c.id = e.course_id WHERE e.user_id = {$user['id']}");
if ($result) {
    $enrolled_courses = $result->fetch_all(MYSQLI_ASSOC);
    // Add dummy progress
    foreach ($enrolled_courses as &$course) {
        $course['progress'] = rand(0, 100); // Placeholder
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress - Dashboard</title>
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
                
                <a href="courses.php" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span class="menu-title">My Courses</span>
                </a>
                
                <a href="progress.php" class="menu-item active">
                    <i class="fas fa-chart-line"></i>
                    <span class="menu-title">Progress</span>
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
                <h1>My Progress</h1>
                <p>Track your learning progress</p>
            </header>

            <div class="content-body">
                <?php if (empty($enrolled_courses)): ?>
                    <div class="card">
                        <div class="card-body">
                            <p>You are not enrolled in any courses yet. <a href="courses.php">Browse courses</a> to get started.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="progress-overview">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo count($enrolled_courses); ?></h3>
                                <p>Courses Enrolled</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo count(array_filter($enrolled_courses, fn($c) => $c['progress'] == 100)); ?></h3>
                                <p>Courses Completed</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo round(array_sum(array_column($enrolled_courses, 'progress')) / count($enrolled_courses)); ?>%</h3>
                                <p>Average Progress</p>
                            </div>
                        </div>
                    </div>

                    <!-- Course Progress -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Course Progress</h3>
                        </div>
                        <div class="card-body">
                            <?php foreach ($enrolled_courses as $course): ?>
                                <div class="progress-item">
                                    <div class="progress-info">
                                        <h4><?php echo htmlspecialchars($course['course_name']); ?></h4>
                                        <p>Enrolled: <?php echo date('M j, Y', strtotime($course['enrolled_at'])); ?></p>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $course['progress']; ?>%"></div>
                                        <span class="progress-text"><?php echo $course['progress']; ?>%</span>
                                    </div>
                                    <div class="progress-actions">
                                        <a href="courses.php" class="btn btn-primary">Continue</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="../js/main.js"></script>
</body>
</html>