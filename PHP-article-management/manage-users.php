<?php
session_start();
require_once './includes/db.php';

// فقط Admin اجازه دسترسی دارد
if (!isset($_SESSION['isLogin']) || $_SESSION['userType'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// برای جلوگیری از حذف خودش
$loggedInAdminId = $_SESSION['userId'] ?? 0;

// حذف کاربر
if (isset($_GET['delete'])) {
    $userId = (int)$_GET['delete'];
    if ($userId !== $loggedInAdminId) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage-users.php");
    exit;
}

// تغییر نقش
if (isset($_GET['role']) && isset($_GET['id'])) {
    $newRole = $_GET['role'];
    $userId = (int)$_GET['id'];

    if ($userId !== $loggedInAdminId && in_array($newRole, ['user', 'admin'])) {
        $stmt = $conn->prepare("UPDATE users SET user_type = ? WHERE id = ?");
        $stmt->bind_param("si", $newRole, $userId);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage-users.php");
    exit;
}

// تنظیمات صفحه‌بندی
$limit = 5; // تعداد کاربران در هر صفحه
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// تعداد کل کاربران
$totalResult = $conn->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalUsers / $limit);

// دریافت کاربران صفحه فعلی
$stmt = $conn->prepare("SELECT * FROM users ORDER BY id ASC LIMIT ?, ?");
$stmt->bind_param("ii", $offset, $limit);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require_once "./includes/header.php";
?>

<div class="container py-5" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">User Management</h2>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php if (count($users) === 0): ?>
        <div class="alert alert-info text-center">No users found.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover bg-white">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>User Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['user_type']) ?></td>
                        <td>
                            <?php if ($user['id'] !== $loggedInAdminId): ?>
                                <?php if ($user['user_type'] === 'admin'): ?>
                                    <a href="?role=user&id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Make User</a>
                                <?php else: ?>
                                    <a href="?role=admin&id=<?= $user['id'] ?>" class="btn btn-info btn-sm">Make Admin</a>
                                <?php endif; ?>
                                <a href="?delete=<?= $user['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                            <?php else: ?>
                                <span class="text-muted">This is you</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- صفحه‌بندی -->
        <nav aria-label="User pagination">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
