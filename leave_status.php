<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('student');

$user = currentUser();
$dashboardLink = 'student_dashboard.php';
$sid = (int)$user['id'];

$result = $conn->query("SELECT * FROM leave_requests WHERE student_id=$sid ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leave Status – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="student_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">My Leave Requests</div>
    <div class="card">
        <?php if ($result->num_rows > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>From</th><th>To</th><th>Reason</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()):
                    $s = $row['status'];
                    $badgeClass = $s === 'Approved' ? 'approved' : ($s === 'Rejected' ? 'rejected' : 'pending');
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['from_date']) ?></td>
                        <td><?= htmlspecialchars($row['to_date']) ?></td>
                        <td><?= htmlspecialchars($row['reason']) ?></td>
                        <td><span class="badge-status badge-<?= $badgeClass ?>"><?= $s ?></span></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="alert alert-info">You haven't submitted any leave requests yet. <a href="apply_leave.php">Apply now →</a></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
