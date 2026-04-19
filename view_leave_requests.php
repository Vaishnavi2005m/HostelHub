<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireAnyRole(['admin', 'warden']);

$user = currentUser();
$dashboardLink = $user['role'] === 'admin' ? 'admin_dashboard.php' : 'warden_dashboard.php';

// Handle approve/reject
if (isset($_GET['id'], $_GET['status']) && in_array($_GET['status'], ['Approved', 'Rejected'])) {
    $id     = (int)$_GET['id'];
    $status = clean($conn, $_GET['status']);
    $conn->query("UPDATE leave_requests SET status='$status' WHERE id=$id");
    header("Location: view_leave_requests.php?msg=" . urlencode("Request $status successfully."));
    exit();
}

$msg = (isset($_GET['msg']) ? $_GET['msg'] : '');
$filter = clean($conn, (isset($_GET['status']) ? $_GET['status'] : ''));
$where  = $filter ? "WHERE lr.status='$filter'" : '';

$requests = $conn->query("
    SELECT lr.*, u.name AS student_name, u.email AS student_email
    FROM leave_requests lr
    LEFT JOIN users u ON lr.student_id = u.id
    $where
    ORDER BY lr.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Requests – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="<?= $dashboardLink ?>" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Leave Requests</div>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card" style="margin-bottom:16px; padding:14px 24px;">
        <form method="GET" style="display:flex; gap:12px; align-items:center;">
            <select name="status" class="form-control" style="width:auto;">
                <option value="">All Requests</option>
                <option value="Pending"  <?= $filter === 'Pending'  ? 'selected' : '' ?>>Pending</option>
                <option value="Approved" <?= $filter === 'Approved' ? 'selected' : '' ?>>Approved</option>
                <option value="Rejected" <?= $filter === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="view_leave_requests.php" class="btn btn-outline btn-sm">Reset</a>
        </form>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Student</th><th>From</th><th>To</th><th>Reason</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if ($requests->num_rows === 0): ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--text-light); padding:24px;">No leave requests found.</td></tr>
                <?php endif; ?>
                <?php while ($row = $requests->fetch_assoc()):
                    $s = $row['status'];
                    $bc = $s === 'Approved' ? 'approved' : ($s === 'Rejected' ? 'rejected' : 'pending');
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars((isset($row['student_name']) ? $row['student_name'] : 'Unknown')) ?></strong><br>
                            <small style="color:var(--text-light);"><?= htmlspecialchars((isset($row['student_email']) ? $row['student_email'] : '')) ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['from_date']) ?></td>
                        <td><?= htmlspecialchars($row['to_date']) ?></td>
                        <td><?= htmlspecialchars(substr($row['reason'], 0, 50)) ?>...</td>
                        <td><span class="badge-status badge-<?= $bc ?>"><?= $s ?></span></td>
                        <td>
                            <?php if ($s === 'Pending'): ?>
                                <a href="?id=<?= $row['id'] ?>&status=Approved" class="btn btn-success btn-sm" onclick="return confirm('Approve this leave?')">Approve</a>
                                <a href="?id=<?= $row['id'] ?>&status=Rejected" class="btn btn-danger btn-sm"  onclick="return confirm('Reject this leave?')">Reject</a>
                            <?php else: ?>
                                <span style="color:var(--text-light); font-size:0.82rem;">Done</span>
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
