<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('admin');

$user = currentUser();
$dashboardLink = 'admin_dashboard.php';

// Stats
$totalStudents  = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='student'")->fetch_assoc()['c'];
$totalWardens   = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='warden'")->fetch_assoc()['c'];
$totalRooms     = $conn->query("SELECT COUNT(*) as c FROM rooms")->fetch_assoc()['c'];
$pendingLeaves  = $conn->query("SELECT COUNT(*) as c FROM leave_requests WHERE status='Pending'")->fetch_assoc()['c'];
$openComplaints = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='Open'")->fetch_assoc()['c'];
$r = $conn->query("SELECT SUM(amount) as s FROM fees WHERE status='Paid'")->fetch_assoc(); $totalFees = $r['s'] ? $r['s'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<div class="page-wrapper">
    <div class="page-title">
        Admin Dashboard
        <small>Welcome back, <?= htmlspecialchars($user['name']) ?>!</small>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="num"><?= $totalStudents ?></div>
            <div class="lbl">Total Students</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $totalWardens ?></div>
            <div class="lbl">Wardens</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $totalRooms ?></div>
            <div class="lbl">Rooms</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $pendingLeaves ?></div>
            <div class="lbl">Pending Leaves</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $openComplaints ?></div>
            <div class="lbl">Open Complaints</div>
        </div>
        <div class="stat-box">
            <div class="num">₹<?= number_format($totalFees) ?></div>
            <div class="lbl">Fees Collected</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-title">👑 Admin Controls</div>
        <div class="dash-grid">
            <a href="register_user.php" class="dash-card">
                <div class="icon icon-blue">👤</div>
                <div class="label">User Management</div>
                <div class="title">Register Users</div>
            </a>
            <a href="manage_users.php" class="dash-card">
                <div class="icon icon-purple">📋</div>
                <div class="label">User Management</div>
                <div class="title">View All Users</div>
            </a>
            <a href="manage_room.php" class="dash-card">
                <div class="icon icon-teal">🛏️</div>
                <div class="label">Room Management</div>
                <div class="title">Manage Rooms</div>
            </a>
            <a href="view_room.php" class="dash-card">
                <div class="icon icon-green">🏠</div>
                <div class="label">Room Management</div>
                <div class="title">View All Rooms</div>
            </a>
            <a href="view_leave_requests.php" class="dash-card">
                <div class="icon icon-orange">📅</div>
                <div class="label">Leave Management</div>
                <div class="title">Leave Requests</div>
            </a>
            <a href="view_complaints.php" class="dash-card">
                <div class="icon icon-red">📣</div>
                <div class="label">Complaints</div>
                <div class="title">Handle Complaints</div>
            </a>
            <a href="view_fees.php" class="dash-card">
                <div class="icon icon-green">💰</div>
                <div class="label">Finance</div>
                <div class="title">Fee Records</div>
            </a>
        </div>
    </div>
</div>

</body>
</html>
