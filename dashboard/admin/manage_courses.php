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

// Handle add course
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $db = new Database();
    $conn = $db->getConnection();

    if ($action === 'add') {
        $name = $_POST['course_name'] ?? '';
        $desc = $_POST['description'] ?? '';
        $cat = $_POST['category'] ?? '';
        $dur = (int)($_POST['duration_hours'] ?? 40);
        $inst = $_POST['instructor'] ?? '';
        $price = (float)($_POST['price'] ?? 0.00);

        $stmt = $conn->prepare("INSERT INTO courses (course_name, description, category, duration_hours, instructor, price) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisd", $name, $desc, $cat, $dur, $inst, $price);
        if ($stmt->execute()) {
            $message = 'Course added successfully!';
        } else {
            $message = 'Error adding course.';
        }
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = 'Course deleted successfully!';
        } else {
            $message = 'Error deleting course.';
        }
    }
}

// Fetch courses
$db = new Database();
$conn = $db->getConnection();
$result = $conn->query("SELECT * FROM courses");
$courses = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Admin Dashboard</title>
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
                <a href="index.php" class="menu-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="menu-title">Admin Dashboard</span>
                </a>
                
                <a href="upload.php" class="menu-item">
                    <i class="fas fa-upload"></i>
                    <span class="menu-title">Upload Materials</span>
                </a>
                
                <a href="manage_users.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span class="menu-title">Manage Users</span>
                </a>
                
                <a href="manage_courses.php" class="menu-item active">
                    <i class="fas fa-book"></i>
                    <span class="menu-title">Manage Courses</span>
                </a>
                
                <a href="../../php/logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="menu-title">Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Manage Courses</h1>
                <p>Add, edit, and delete courses</p>
            </header>

            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Add Course Form -->
                <div class="card">
                    <div class="card-header">
                        <h3>Add New Course</h3>
                    </div>
                    <div class="card-body">
                        <form action="manage_courses.php" method="post" class="form-inline">
                            <input type="hidden" name="action" value="add">
                            <div class="form-group">
                                <label>Course Name</label>
                                <input type="text" name="course_name" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" rows="2"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Category</label>
                                <input type="text" name="category" required>
                            </div>
                            <div class="form-group">
                                <label>Duration (hours)</label>
                                <input type="number" name="duration_hours" value="40">
                            </div>
                            <div class="form-group">
                                <label>Instructor</label>
                                <input type="text" name="instructor">
                            </div>
                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" step="0.01" name="price" value="0.00">
                            </div>
                            <button type="submit" class="btn btn-primary">Add Course</button>
                        </form>
                    </div>
                </div>

                <!-- Courses List -->
                <div class="card">
                    <div class="card-header">
                        <h3>All Courses</h3>
                    </div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Course Name</th>
                                    <th>Category</th>
                                    <th>Instructor</th>
                                    <th>Price</th>
                                    <th>Students</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses as $course): ?>
                                    <tr>
                                        <td><?php echo $course['id']; ?></td>
                                        <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                        <td><?php echo htmlspecialchars($course['category']); ?></td>
                                        <td><?php echo htmlspecialchars($course['instructor']); ?></td>
                                        <td>$<?php echo number_format($course['price'], 2); ?></td>
                                        <td><?php echo $course['students_enrolled']; ?></td>
                                        <td>
                                            <form action="manage_courses.php" method="post" style="display:inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this course?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../../js/main.js"></script>
</body>
</html>