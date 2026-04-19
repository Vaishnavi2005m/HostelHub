<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireAnyRole(['admin', 'warden']);

$user = currentUser();
$dashboardLink = $user['role'] === 'admin' ? 'admin_dashboard.php' : 'warden_dashboard.php';

// Mark resolved
if (isset($_GET['resolve']) && is_numeric($_GET['resolve'])) {
    $id = (int)$_GET['resolve'];
    $conn->query("UPDATE complaints SET status='Resolved' WHERE id=$id");
    header("Location: view_complaints.php?msg=Complaint+marked+as+resolved.");
    exit();
}

$msg = (isset($_GET['msg']) ? $_GET['msg'] : '');
$filter = clean($conn, (isset($_GET['status']) ? $_GET['status'] : ''));
$where  = $filter ? "WHERE c.status='$filter'" : '';

$complaints = $conn->query("
    SELECT c.*, u.name AS student_name
    FROM complaints c
    LEFT JOIN users u ON c.student_id = u.id
    $where
    ORDER BY c.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="<?= $dashboardLink ?>" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Complaints</div>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card" style="margin-bottom:16px; padding:14px 24px;">
        <form method="GET" style="display:flex; gap:12px; align-items:center;">
            <select name="status" class="form-control" style="width:auto;">
                <option value="">All Complaints</option>
                <option value="Open"     <?= $filter === 'Open'     ? 'selected' : '' ?>>Open</option>
                <option value="Resolved" <?= $filter === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="view_complaints.php" class="btn btn-outline btn-sm">Reset</a>
        </form>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Student</th><th>Subject</th><th>Description</th><th>Status</th><th>Submitted</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if ($complaints->num_rows === 0): ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--text-light); padding:24px;">No complaints found.</td></tr>
                <?php endif; ?>
                <?php while ($row = $complaints->fetch_assoc()):
                    $sc = $row['status'] === 'Resolved' ? 'resolved' : 'open';
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars((isset($row['student_name']) ? $row['student_name'] : 'Unknown')) ?></td>
                        <td><?= htmlspecialchars($row['subject']) ?></td>
                        <td style="max-width:220px;"><?= htmlspecialchars(substr($row['description'], 0, 80)) ?>...</td>
                        <td><span class="badge-status badge-<?= $sc ?>"><?= $row['status'] ?></span></td>
                        <td style="white-space:nowrap; font-size:0.83rem;"><?= htmlspecialchars((isset($row['submitted_at']) ? $row['submitted_at'] : '-')) ?></td>
                        <td>
                            <?php if ($row['status'] === 'Open'): ?>
                                <a href="?resolve=<?= $row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Mark as resolved?')">Resolve</a>
                            <?php else: ?>
                                <span style="color:var(--text-light); font-size:0.82rem;">✓ Done</span>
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
