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

$query = $_GET['q'] ?? '';
$results = [];

if ($query) {
    $db = new Database();
    $conn = $db->getConnection();

    // Search courses
    $stmt = $conn->prepare("SELECT 'course' as type, id, course_name as title, description, category as subtitle FROM courses WHERE course_name LIKE ? OR description LIKE ?");
    $searchTerm = '%' . $query . '%';
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $courseResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Search materials
    $stmt = $conn->prepare("SELECT 'material' as type, id, title, description, file_url as subtitle FROM course_materials WHERE title LIKE ? OR description LIKE ?");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $materialResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $results = array_merge($courseResults, $materialResults);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Dashboard</title>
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
                
                <a href="search.php" class="menu-item active">
                    <i class="fas fa-search"></i>
                    <span class="menu-title">Search</span>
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
                <h1>Search Results</h1>
                <p>Results for "<?php echo htmlspecialchars($query); ?>"</p>
            </header>

            <div class="content-body">
                <?php if (!$query): ?>
                    <div class="card">
                        <div class="card-body">
                            <p>Enter a search term to find courses and materials.</p>
                        </div>
                    </div>
                <?php elseif (empty($results)): ?>
                    <div class="card">
                        <div class="card-body">
                            <p>No results found for "<?php echo htmlspecialchars($query); ?>".</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="search-results">
                        <?php foreach ($results as $result): ?>
                            <div class="search-result-item">
                                <div class="result-icon">
                                    <i class="fas fa-<?php echo $result['type'] === 'course' ? 'book' : 'file'; ?>"></i>
                                </div>
                                <div class="result-content">
                                    <h4><?php echo htmlspecialchars($result['title']); ?></h4>
                                    <p><?php echo htmlspecialchars($result['description']); ?></p>
                                    <small><?php echo htmlspecialchars($result['subtitle']); ?> • <?php echo ucfirst($result['type']); ?></small>
                                </div>
                                <div class="result-actions">
                                    <a href="<?php echo $result['type'] === 'course' ? 'courses.php' : '#'; ?>" class="btn btn-primary">View</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="../js/main.js"></script>
</body>
</html>