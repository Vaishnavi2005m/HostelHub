<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('student');

$user = currentUser();
$dashboardLink = 'student_dashboard.php';
$sid = (int)$user['id'];
$message = ''; $msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from_date = clean($conn, (isset($_POST['from_date']) ? $_POST['from_date'] : ''));
    $to_date   = clean($conn, (isset($_POST['to_date']) ? $_POST['to_date'] : ''));
    $reason    = clean($conn, (isset($_POST['reason']) ? $_POST['reason'] : ''));

    if (!$from_date || !$to_date || !$reason) {
        $message = 'All fields are required.'; $msgType = 'error';
    } elseif ($to_date < $from_date) {
        $message = 'End date cannot be before start date.'; $msgType = 'error';
    } else {
        $sql = "INSERT INTO leave_requests (student_id, from_date, to_date, reason, status)
                VALUES ($sid, '$from_date', '$to_date', '$reason', 'Pending')";
        if ($conn->query($sql)) {
            $message = '✅ Leave request submitted successfully. You will be notified once reviewed.';
            $msgType = 'success';
        } else {
            $message = 'Error: ' . $conn->error; $msgType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Leave – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="student_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Apply for Leave</div>
    <div class="card" style="max-width:500px;">
        <div class="card-title">📅 Leave Application</div>
        <?php if ($message): ?>
            <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>From Date</label>
                <input type="date" name="from_date" class="form-control" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label>To Date</label>
                <input type="date" name="to_date" class="form-control" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label>Reason for Leave</label>
                <textarea name="reason" class="form-control" rows="4" placeholder="Briefly describe your reason..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Submit Application</button>
        </form>
    </div>
</div>
</body>
</html>
