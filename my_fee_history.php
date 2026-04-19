<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('student');

$user = currentUser();
$dashboardLink = 'student_dashboard.php';
$sid = (int)$user['id'];

$fees = $conn->query("SELECT * FROM fees WHERE student_id=$sid ORDER BY paid_at DESC");
$r = $conn->query("SELECT SUM(amount) as s FROM fees WHERE student_id=$sid AND status='Paid'")->fetch_assoc(); $total = $r['s'] ? $r['s'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee History – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="student_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">My Fee History</div>
    <div class="stats-row" style="max-width:320px; margin-bottom:20px;">
        <div class="stat-box">
            <div class="num">₹<?= number_format($total) ?></div>
            <div class="lbl">Total Paid</div>
        </div>
    </div>
    <div class="card">
        <?php if ($fees->num_rows > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Month</th><th>Amount</th><th>Status</th><th>Paid At</th></tr>
                </thead>
                <tbody>
                <?php while ($row = $fees->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars((isset($row['month']) ? $row['month'] : '-')) ?></td>
                        <td>₹<?= number_format($row['amount']) ?></td>
                        <td><span class="badge-status badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                        <td><?= htmlspecialchars((isset($row['paid_at']) ? $row['paid_at'] : '-')) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="alert alert-info">No fee records found. <a href="pay_fee.php">Pay now →</a></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
