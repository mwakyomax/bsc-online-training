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

// Fetch announcements (assuming announcements table exists)
$db = new Database();
$conn = $db->getConnection();

$announcements = [];
$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 10");
if ($result) {
    $announcements = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum - Dashboard</title>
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
                
                <a href="forum.php" class="menu-item active">
                    <i class="fas fa-comments"></i>
                    <span class="menu-title">Forum</span>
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
                <h1>Forum & Discussions</h1>
                <p>Connect with other learners and instructors</p>
            </header>

            <div class="content-body">
                <!-- Announcements -->
                <div class="card">
                    <div class="card-header">
                        <h3>Latest Announcements</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($announcements)): ?>
                            <p>No announcements at this time.</p>
                        <?php else: ?>
                            <?php foreach ($announcements as $announcement): ?>
                                <div class="announcement-item">
                                    <h4><?php echo htmlspecialchars($announcement['title'] ?? 'Announcement'); ?></h4>
                                    <p><?php echo htmlspecialchars($announcement['content'] ?? ''); ?></p>
                                    <small>Posted: <?php echo date('M j, Y', strtotime($announcement['created_at'])); ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Discussion Placeholder -->
                <div class="card">
                    <div class="card-header">
                        <h3>Discussion Forums</h3>
                    </div>
                    <div class="card-body">
                        <p>Discussion forums would be displayed here, allowing users to post questions, share insights, and collaborate.</p>
                        <p>This is a placeholder for forum functionality.</p>
                        <div class="forum-categories">
                            <div class="forum-category">
                                <h4>General Discussion</h4>
                                <p>General topics and community chat</p>
                            </div>
                            <div class="forum-category">
                                <h4>Course Help</h4>
                                <p>Get help with course materials</p>
                            </div>
                            <div class="forum-category">
                                <h4>Study Groups</h4>
                                <p>Find study partners</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/main.js"></script>
</body>
</html>