<?php
session_start();
require_once '../../config.php';
require_once '../../auth.php';

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../../login.html');
    exit();
}

$user = $auth->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BSC Online Training</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="../../index.html" class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>BSC Training</span>
                </a>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <img src="../../uploads/profiles/<?php echo $user['image']; ?>" alt="<?php echo $user['name']; ?>">
                    </div>
                    <div class="user-details">
                        <h4><?php echo $user['name']; ?></h4>
                        <span>Administrator</span>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-menu">
                <a href="index.php" class="menu-item active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="menu-title">Admin Dashboard</span>
                </a>
                
                <div class="menu-divider"></div>
                
                <a href="users.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span class="menu-title">Manage Users</span>
                </a>
                
                <a href="courses-admin.php" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span class="menu-title">Manage Courses</span>
                </a>
                
                <a href="upload.php" class="menu-item">
                    <i class="fas fa-upload"></i>
                    <span class="menu-title">Upload Materials</span>
                </a>
                
                <a href="announcements-admin.php" class="menu-item">
                    <i class="fas fa-bullhorn"></i>
                    <span class="menu-title">Announcements</span>
                </a>
                
                <a href="reports.php" class="menu-item">
                    <i class="fas fa-chart-bar"></i>
                    <span class="menu-title">Reports</span>
                </a>
                
                <div class="menu-divider"></div>
                
                <a href="../index.php" class="menu-item">
                    <i class="fas fa-user"></i>
                    <span class="menu-title">User Dashboard</span>
                </a>
                
                <a href="../../php/logout.php" class="menu-item logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-title">Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search users, courses...">
                </div>
                
                <div class="top-bar-actions">
                    <div class="user-menu">
                        <button class="user-menu-btn">
                            <img src="../../uploads/profiles/<?php echo $user['image']; ?>" alt="<?php echo $user['name']; ?>">
                            <span>Admin</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        
                        <div class="user-menu-dropdown">
                            <a href="../profile.php">
                                <i class="fas fa-user"></i>
                                My Profile
                            </a>
                            <a href="../settings.php">
                                <i class="fas fa-cog"></i>
                                Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="../../php/logout.php">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Admin Content -->
            <div class="dashboard-content">
                <!-- Admin Header -->
                <div class="admin-header dashboard-section">
                    <h2><i class="fas fa-user-shield"></i> Administrator Dashboard</h2>
                    <p>Manage the BSC Online Training platform</p>
                </div>

                <!-- Admin Quick Actions -->
                <div class="quick-actions dashboard-section">
                    <h3>Quick Actions</h3>
                    <div class="action-grid">
                        <a href="users.php" class="action-card">
                            <i class="fas fa-user-plus"></i>
                            <span>Add New User</span>
                        </a>
                        
                        <a href="courses-admin.php?action=add" class="action-card">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add Course</span>
                        </a>
                        
                        <a href="upload.php" class="action-card">
                            <i class="fas fa-upload"></i>
                            <span>Upload Materials</span>
                        </a>
                        
                        <a href="announcements-admin.php?action=add" class="action-card">
                            <i class="fas fa-bullhorn"></i>
                            <span>Create Announcement</span>
                        </a>
                    </div>
                </div>

                <!-- Admin Stats -->
                <div class="stats-grid">
                    <div class="stat-card admin-stat">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>1,250</h3>
                            <p>Total Users</p>
                            <span class="stat-trend up">+12% this month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card admin-stat">
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-info">
                            <h3>6</h3>
                            <p>Active Courses</p>
                            <span class="stat-trend up">+1 this month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card admin-stat">
                        <div class="stat-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-info">
                            <h3>156</h3>
                            <p>Course Materials</p>
                            <span class="stat-trend up">+24 this month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card admin-stat">
                        <div class="stat-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-info">
                            <h3>342</h3>
                            <p>Forum Posts</p>
                            <span class="stat-trend up">+45 this month</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h3>Recent Users</h3>
                        <a href="users.php" class="view-all">View All</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="user-cell">
                                            <img src="../../uploads/profiles/default.jpg" alt="User">
                                            <span>John Doe</span>
                                        </div>
                                    </td>
                                    <td>john@example.com</td>
                                    <td><span class="badge user">User</span></td>
                                    <td>2024-01-15</td>
                                    <td><span class="badge active">Active</span></td>
                                    <td>
                                        <button class="btn-icon" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-icon danger" title="Delete"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <!-- More rows... -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Course Materials -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h3>Recent Course Materials</h3>
                        <a href="upload.php" class="view-all">View All</a>
                    </div>
                    
                    <div class="materials-list">
                        <div class="material-item">
                            <div class="material-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="material-info">
                                <h4>Network Security Guide</h4>
                                <p>Cyber Security • Uploaded 2 days ago</p>
                            </div>
                            <div class="material-actions">
                                <span class="badge book">Book</span>
                                <button class="btn-icon"><i class="fas fa-download"></i></button>
                            </div>
                        </div>
                        
                        <div class="material-item">
                            <div class="material-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <div class="material-info">
                                <h4>Cloud Architecture Video</h4>
                                <p>Cloud Computing • Uploaded 3 days ago</p>
                            </div>
                            <div class="material-actions">
                                <span class="badge video">Video</span>
                                <button class="btn-icon"><i class="fas fa-download"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../../js/admin.js"></script>
</body>
</html>
