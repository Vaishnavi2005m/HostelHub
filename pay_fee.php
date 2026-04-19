<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('student');

$user = currentUser();
$dashboardLink = 'student_dashboard.php';
$sid = (int)$user['id'];
$message = ''; $msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = clean($conn, (isset($_POST['amount']) ? $_POST['amount'] : ''));
    $month  = clean($conn, (isset($_POST['month']) ? $_POST['month'] : ''));

    if (!$amount || !$month || !is_numeric($amount) || $amount <= 0) {
        $message = 'Please enter a valid amount and month.'; $msgType = 'error';
    } else {
        $sql = "INSERT INTO fees (student_id, amount, month, status, paid_at)
                VALUES ($sid, '$amount', '$month', 'Paid', NOW())";
        if ($conn->query($sql)) {
            $message = "✅ Fee of ₹$amount for $month recorded successfully!"; $msgType = 'success';
        } else {
            $message = 'Error: ' . $conn->error; $msgType = 'error';
        }
    }
}

$r = $conn->query("SELECT SUM(amount) as s FROM fees WHERE student_id=$sid AND status='Paid'")->fetch_assoc(); $totalPaid = $r['s'] ? $r['s'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Fees – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="student_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Pay Hostel Fee</div>

    <div class="stats-row" style="max-width:320px;">
        <div class="stat-box">
            <div class="num">₹<?= number_format($totalPaid) ?></div>
            <div class="lbl">Total Paid So Far</div>
        </div>
    </div>

    <div class="card" style="max-width:480px;">
        <div class="card-title">💳 Fee Payment</div>
        <?php if ($message): ?>
            <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Month</label>
                <input type="month" name="month" class="form-control" required value="<?= date('Y-m') ?>">
            </div>
            <div class="form-group">
                <label>Amount (₹)</label>
                <input type="number" name="amount" class="form-control" placeholder="e.g. 5000" required min="1">
            </div>
            <button type="submit" class="btn btn-success btn-block">💳 Submit Payment</button>
        </form>
        <p style="margin-top:14px; font-size:0.82rem; color:var(--text-light);">Note: This records your payment. Please pay at the hostel office.</p>
    </div>
</div>
</body>
</html>
