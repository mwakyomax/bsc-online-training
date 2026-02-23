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

// Fetch notifications (placeholder - using announcements as notifications)
$db = new Database();
$conn = $db->getConnection();

$notifications = [];
$result = $conn->query("SELECT *, 'announcement' as type FROM announcements ORDER BY created_at DESC LIMIT 10");
if ($result) {
    $notifications = $result->fetch_all(MYSQLI_ASSOC);
}

// Mark as read (placeholder)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    // In a real system, update notification status
    $message = 'Notifications marked as read.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Dashboard</title>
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
                
                <a href="notifications.php" class="menu-item active">
                    <i class="fas fa-bell"></i>
                    <span class="menu-title">Notifications</span>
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
                <h1>Notifications</h1>
                <p>Stay updated with the latest news and messages</p>
            </header>

            <div class="content-body">
                <?php if (isset($message)): ?>
                    <div class="alert alert-success">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3>Recent Notifications</h3>
                        <form action="notifications.php" method="post" style="display:inline;">
                            <button type="submit" name="mark_read" class="btn btn-outline">Mark All as Read</button>
                        </form>
                    </div>
                    <div class="card-body">
                        <?php if (empty($notifications)): ?>
                            <p>No new notifications.</p>
                        <?php else: ?>
                            <div class="notifications-list">
                                <?php foreach ($notifications as $notification): ?>
                                    <div class="notification-item">
                                        <div class="notification-icon">
                                            <i class="fas fa-bullhorn"></i>
                                        </div>
                                        <div class="notification-content">
                                            <h4><?php echo htmlspecialchars($notification['title'] ?? 'Notification'); ?></h4>
                                            <p><?php echo htmlspecialchars($notification['content'] ?? ''); ?></p>
                                            <small><?php echo date('M j, Y H:i', strtotime($notification['created_at'])); ?></small>
                                        </div>
                                        <div class="notification-actions">
                                            <button class="btn btn-sm">Mark Read</button>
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