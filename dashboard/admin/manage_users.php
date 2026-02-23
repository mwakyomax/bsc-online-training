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

// Handle actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $db = new Database();
    $conn = $db->getConnection();

    if ($action === 'update' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $role = $_POST['role'] ?? 'user';
        $status = $_POST['status'] ?? 'active';

        $stmt = $conn->prepare("UPDATE users SET role = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssi", $role, $status, $id);
        if ($stmt->execute()) {
            $message = 'User updated successfully!';
        } else {
            $message = 'Error updating user.';
        }
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        if ($id !== $user['id']) { // Don't delete self
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $message = 'User deleted successfully!';
            } else {
                $message = 'Error deleting user.';
            }
        } else {
            $message = 'Cannot delete your own account.';
        }
    }
}

// Fetch users
$db = new Database();
$conn = $db->getConnection();
$result = $conn->query("SELECT id, full_name, email, phone, role, status, created_at FROM users ORDER BY created_at DESC");
$users = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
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
                
                <a href="manage_users.php" class="menu-item active">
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
                <h1>Manage Users</h1>
                <p>View and manage user accounts</p>
            </header>

            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-success">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Users List -->
                <div class="card">
                    <div class="card-header">
                        <h3>All Users</h3>
                    </div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><?php echo $u['id']; ?></td>
                                        <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td><?php echo htmlspecialchars($u['phone']); ?></td>
                                        <td>
                                            <form action="manage_users.php" method="post" style="display:inline;">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                                <select name="role" onchange="this.form.submit()">
                                                    <option value="user" <?php echo $u['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                                                    <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="manage_users.php" method="post" style="display:inline;">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                                <select name="status" onchange="this.form.submit()">
                                                    <option value="active" <?php echo $u['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                    <option value="inactive" <?php echo $u['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td><?php echo date('Y-m-d', strtotime($u['created_at'])); ?></td>
                                        <td>
                                            <?php if ($u['id'] !== $user['id']): ?>
                                                <form action="manage_users.php" method="post" style="display:inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</button>
                                                </form>
                                            <?php endif; ?>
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