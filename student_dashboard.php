<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('student');

$user = currentUser();
$dashboardLink = 'student_dashboard.php';
$sid = (int)$user['id'];

// My stats
$myLeaves   = $conn->query("SELECT COUNT(*) as c FROM leave_requests WHERE student_id=$sid")->fetch_assoc()['c'];
$pendLeaves = $conn->query("SELECT COUNT(*) as c FROM leave_requests WHERE student_id=$sid AND status='Pending'")->fetch_assoc()['c'];
$myComplaints = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE student_id=$sid")->fetch_assoc()['c'];
$r = $conn->query("SELECT SUM(amount) as s FROM fees WHERE student_id=$sid AND status='Paid'")->fetch_assoc(); $feesPaid = $r['s'] ? $r['s'] : 0;

// My room
$myRoom = $conn->query("SELECT r.room_number FROM room_assignments ra JOIN rooms r ON ra.room_id=r.id WHERE ra.student_id=$sid LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<div class="page-wrapper">
    <div class="page-title">
        My Dashboard
        <small>Welcome, <?= htmlspecialchars($user['name']) ?>!</small>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="num"><?= $myRoom ? htmlspecialchars($myRoom['room_number']) : 'N/A' ?></div>
            <div class="lbl">My Room</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $myLeaves ?></div>
            <div class="lbl">Leave Requests</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $pendLeaves ?></div>
            <div class="lbl">Pending Leaves</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $myComplaints ?></div>
            <div class="lbl">My Complaints</div>
        </div>
        <div class="stat-box">
            <div class="num">₹<?= number_format($feesPaid) ?></div>
            <div class="lbl">Fees Paid</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-title">🎓 Student Actions</div>
        <div class="dash-grid">
            <a href="room_booking.php" class="dash-card">
                <div class="icon icon-teal">🛏️</div>
                <div class="label">Accommodation</div>
                <div class="title">Book a Room</div>
            </a>
            <a href="apply_leave.php" class="dash-card">
                <div class="icon icon-orange">📅</div>
                <div class="label">Leave</div>
                <div class="title">Apply for Leave</div>
            </a>
            <a href="leave_status.php" class="dash-card">
                <div class="icon icon-blue">🔍</div>
                <div class="label">Leave</div>
                <div class="title">My Leave Status</div>
            </a>
            <a href="submit_complaints.php" class="dash-card">
                <div class="icon icon-red">📣</div>
                <div class="label">Support</div>
                <div class="title">Submit Complaint</div>
            </a>
            <a href="pay_fee.php" class="dash-card">
                <div class="icon icon-green">💳</div>
                <div class="label">Finance</div>
                <div class="title">Pay Fees</div>
            </a>
            <a href="my_fee_history.php" class="dash-card">
                <div class="icon icon-purple">📊</div>
                <div class="label">Finance</div>
                <div class="title">Fee History</div>
            </a>
        </div>
    </div>
</div>

</body>
</html>
