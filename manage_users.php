<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('admin');

$user = currentUser();
$dashboardLink = 'admin_dashboard.php';
$message = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId !== (int)$user['id']) {
        $conn->query("DELETE FROM users WHERE id=$delId");
        $message = 'User deleted successfully.';
    } else {
        $message = 'You cannot delete your own account.';
    }
}

$filter = clean($conn, (isset($_GET['role']) ? $_GET['role'] : ''));
$where  = $filter ? "WHERE role='$filter'" : '';
$users  = $conn->query("SELECT * FROM users $where ORDER BY role, name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<div class="page-wrapper">
    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">All Users</div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Filter -->
    <div class="card" style="margin-bottom:16px; padding:16px 24px;">
        <form method="GET" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <label style="font-weight:600; font-size:0.88rem; color:var(--text-mid);">Filter by Role:</label>
            <select name="role" class="form-control" style="width:auto; padding:8px 14px;">
                <option value="">All Roles</option>
                <option value="student" <?= $filter === 'student' ? 'selected' : '' ?>>Students</option>
                <option value="warden"  <?= $filter === 'warden'  ? 'selected' : '' ?>>Wardens</option>
                <option value="admin"   <?= $filter === 'admin'   ? 'selected' : '' ?>>Admins</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="manage_users.php" class="btn btn-outline btn-sm">Reset</a>
            <a href="register_user.php" class="btn btn-success btn-sm" style="margin-left:auto;">+ Add User</a>
        </form>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><span class="badge-status badge-<?= $row['role'] === 'admin' ? 'approved' : ($row['role'] === 'warden' ? 'resolved' : 'pending') ?>"><?= ucfirst($row['role']) ?></span></td>
                        <td>
                            <?php if ($row['id'] != $user['id']): ?>
                                <a href="manage_users.php?delete=<?= $row['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete <?= htmlspecialchars($row['name']) ?>? This cannot be undone.')">Delete</a>
                            <?php else: ?>
                                <span style="color:var(--text-light); font-size:0.82rem;">You</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
