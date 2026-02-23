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

// Handle file upload
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['material'])) {
    $file = $_FILES['material'];
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';

    $materialType = 'document'; // default
    if ($category === 'video') $materialType = 'video';
    elseif ($category === 'presentation') $materialType = 'document';

    if ($file['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/materials/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($file['name']);
        $filePath = 'uploads/materials/' . $fileName; // relative path for file_url

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
            // Save to database
            $db = new Database();
            $conn = $db->getConnection();
            $stmt = $conn->prepare("INSERT INTO course_materials (material_type, title, description, file_url, uploaded_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $materialType, $title, $description, $filePath, $user['id']);
            if ($stmt->execute()) {
                $message = 'Material uploaded successfully!';
            } else {
                $message = 'Database error.';
            }
        } else {
            $message = 'Failed to move uploaded file.';
        }
    } else {
        $message = 'Upload error: ' . $file['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Materials - Admin Dashboard</title>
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
                
                <a href="upload.php" class="menu-item active">
                    <i class="fas fa-upload"></i>
                    <span class="menu-title">Upload Materials</span>
                </a>
                
                <a href="manage_users.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span class="menu-title">Manage Users</span>
                </a>
                
                <a href="manage_courses.php" class="menu-item">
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
                <h1>Upload Materials</h1>
                <p>Upload course materials, documents, and resources</p>
            </header>

            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="upload-form-container">
                    <form action="upload.php" method="post" enctype="multipart/form-data" class="upload-form">
                        <div class="form-group">
                            <label for="title">Material Title</label>
                            <input type="text" id="title" name="title" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="document">Document</option>
                                <option value="video">Video</option>
                                <option value="presentation">Presentation</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="material">Select File</label>
                            <input type="file" id="material" name="material" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Material
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="../../js/main.js"></script>
</body>
</html>