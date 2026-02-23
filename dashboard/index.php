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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BSC Online Training</title>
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
                <a href="index.php" class="menu-item active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="menu-title">Dashboard</span>
                </a>
                
                <a href="courses.php" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span class="menu-title">My Courses</span>
                    <span class="menu-badge">6</span>
                </a>
                
                <a href="search.php" class="menu-item">
                    <i class="fas fa-search"></i>
                    <span class="menu-title">Search</span>
                </a>
                
                <a href="progress.php" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span class="menu-title">Progress</span>
                </a>
                
                <a href="materials.php" class="menu-item">
                    <i class="fas fa-file-alt"></i>
                    <span class="menu-title">Materials</span>
                </a>
                
                <a href="forum.php" class="menu-item">
                    <i class="fas fa-comments"></i>
                    <span class="menu-title">Forum</span>
                    <span class="menu-badge">3</span>
                </a>
                
                <div class="menu-divider"></div>
                
                <a href="profile.php" class="menu-item">
                    <i class="fas fa-user"></i>
                    <span class="menu-title">Profile</span>
                </a>
                
                <a href="settings.php" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span class="menu-title">Settings</span>
                </a>
                
                <a href="notifications.php" class="menu-item">
                    <i class="fas fa-bell"></i>
                    <span class="menu-title">Notifications</span>
                    <span class="menu-badge">5</span>
                </a>
                
                <div class="menu-divider"></div>
                
                <?php if ($auth->isAdmin()): ?>
                <a href="admin/index.php" class="menu-item admin-menu">
                    <i class="fas fa-user-shield"></i>
                    <span class="menu-title">Admin Panel</span>
                </a>
                <?php endif; ?>
                
                <a href="../php/logout.php" class="menu-item logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-title">Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <header class="top-bar">
                <form action="search.php" method="get" class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="q" placeholder="Search courses, materials..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                    <button type="submit" style="display:none;"></button>
                </form>
                
                <div class="top-bar-actions">
                    <button class="notification-btn">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </button>
                    
                    <div class="user-menu">
                        <button class="user-menu-btn">
                            <img src="../uploads/profiles/<?php echo $user['image']; ?>" alt="<?php echo $user['name']; ?>">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        
                        <div class="user-menu-dropdown">
                            <a href="profile.php">
                                <i class="fas fa-user"></i>
                                My Profile
                            </a>
                            <a href="settings.php">
                                <i class="fas fa-cog"></i>
                                Settings
                            </a>
                            <a href="notifications.php">
                                <i class="fas fa-bell"></i>
                                Notifications
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="../php/logout.php">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Welcome Message -->
                <div class="welcome-message dashboard-section">
                    <h2>Welcome back, <?php echo $user['name']; ?>!</h2>
                    <p>Continue your learning journey with BSC Online Training</p>
                </div>

                <!-- Stats Overview -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon courses">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-info">
                            <h3>6</h3>
                            <p>Enrolled Courses</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon progress">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-info">
                            <h3>68%</h3>
                            <p>Overall Progress</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon certificates">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="stat-info">
                            <h3>2</h3>
                            <p>Certificates Earned</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon students">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>124</h3>
                            <p>Learning Hours</p>
                        </div>
                    </div>
                </div>

                <!-- My Courses -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h3>My Courses</h3>
                        <a href="courses.php" class="view-all">View All</a>
                    </div>
                    
                    <div class="course-cards">
                        <!-- Course Card 1 -->
                        <div class="dashboard-course-card">
                            <div class="course-header">
                                <h4>Cyber Security</h4>
                                <span class="course-category">Security</span>
                            </div>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 75%"></div>
                                </div>
                                <div class="progress-text">
                                    <span>Progress</span>
                                    <span>75%</span>
                                </div>
                            </div>
                            <div class="course-actions">
                                <a href="course-view.php?id=1" class="btn btn-primary btn-small">Continue</a>
                                <a href="#" class="btn btn-outline btn-small">Materials</a>
                            </div>
                        </div>
                        
                        <!-- Course Card 2 -->
                        <div class="dashboard-course-card">
                            <div class="course-header">
                                <h4>Cloud Computing</h4>
                                <span class="course-category">Cloud</span>
                            </div>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 45%"></div>
                                </div>
                                <div class="progress-text">
                                    <span>Progress</span>
                                    <span>45%</span>
                                </div>
                            </div>
                            <div class="course-actions">
                                <a href="course-view.php?id=2" class="btn btn-primary btn-small">Continue</a>
                                <a href="#" class="btn btn-outline btn-small">Materials</a>
                            </div>
                        </div>
                        
                        <!-- Course Card 3 -->
                        <div class="dashboard-course-card">
                            <div class="course-header">
                                <h4>Database Management</h4>
                                <span class="course-category">Database</span>
                            </div>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 30%"></div>
                                </div>
                                <div class="progress-text">
                                    <span>Progress</span>
                                    <span>30%</span>
                                </div>
                            </div>
                            <div class="course-actions">
                                <a href="course-view.php?id=3" class="btn btn-primary btn-small">Continue</a>
                                <a href="#" class="btn btn-outline btn-small">Materials</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Announcements -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h3>Announcements</h3>
                        <a href="announcements.php" class="view-all">View All</a>
                    </div>
                    
                    <ul class="announcement-list">
                        <li class="announcement-item">
                            <div class="announcement-header">
                                <h4 class="announcement-title">New Course Material Uploaded</h4>
                                <span class="announcement-date">2 days ago</span>
                            </div>
                            <p class="announcement-content">Check out the new videos in the Cyber Security course.</p>
                        </li>
                        
                        <li class="announcement-item">
                            <div class="announcement-header">
                                <h4 class="announcement-title">System Maintenance</h4>
                                <span class="announcement-date">5 days ago</span>
                            </div>
                            <p class="announcement-content">The platform will be unavailable on Sunday from 2 AM to 4 AM.</p>
                        </li>
                        
                        <li class="announcement-item">
                            <div class="announcement-header">
                                <h4 class="announcement-title">Forum Guidelines Updated</h4>
                                <span class="announcement-date">1 week ago</span>
                            </div>
                            <p class="announcement-content">Please review the updated forum guidelines for better community interaction.</p>
                        </li>
                    </ul>
                </div>

                <!-- Recent Activity -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h3>Recent Activity</h3>
                    </div>
                    
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <div class="activity-content">
                                <p>Completed "Network Security Basics" video</p>
                                <span class="activity-time">2 hours ago</span>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div class="activity-content">
                                <p>Posted a comment in Cloud Computing forum</p>
                                <span class="activity-time">1 day ago</span>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="activity-content">
                                <p>Downloaded "Database Design Patterns" PDF</p>
                                <span class="activity-time">2 days ago</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/dashboard.js"></script>
</body>
</html>
