<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('admin');

$user = currentUser();
$dashboardLink = 'admin_dashboard.php';

$fees  = $conn->query("SELECT f.*, u.name AS student_name FROM fees f LEFT JOIN users u ON f.student_id = u.id ORDER BY f.paid_at DESC");
$r = $conn->query("SELECT SUM(amount) as s FROM fees WHERE status='Paid'")->fetch_assoc(); $total = $r['s'] ? $r['s'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Records – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Fee Records</div>

    <div class="stats-row" style="max-width:320px; margin-bottom:20px;">
        <div class="stat-box">
            <div class="num">₹<?= number_format($total) ?></div>
            <div class="lbl">Total Collected</div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Student</th><th>Month</th><th>Amount</th><th>Status</th><th>Paid At</th></tr>
                </thead>
                <tbody>
                <?php if ($fees->num_rows === 0): ?>
                    <tr><td colspan="6" style="text-align:center; color:var(--text-light); padding:24px;">No fee records yet.</td></tr>
                <?php endif; ?>
                <?php while ($row = $fees->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars((isset($row['student_name']) ? $row['student_name'] : 'Unknown')) ?></td>
                        <td><?= htmlspecialchars((isset($row['month']) ? $row['month'] : '-')) ?></td>
                        <td><strong>₹<?= number_format($row['amount']) ?></strong></td>
                        <td><span class="badge-status badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                        <td style="font-size:0.83rem;"><?= htmlspecialchars((isset($row['paid_at']) ? $row['paid_at'] : '-')) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
