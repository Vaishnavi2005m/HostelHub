<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('warden');

$user = currentUser();
$dashboardLink = 'warden_dashboard.php';

// Stats
$pendingLeaves  = $conn->query("SELECT COUNT(*) as c FROM leave_requests WHERE status='Pending'")->fetch_assoc()['c'];
$openComplaints = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='Open'")->fetch_assoc()['c'];
$totalRooms     = $conn->query("SELECT COUNT(*) as c FROM rooms")->fetch_assoc()['c'];
$r = $conn->query("SELECT SUM(occupied) as s FROM rooms")->fetch_assoc(); $occupiedBeds = $r['s'] ? $r['s'] : 0;
$r2 = $conn->query("SELECT SUM(capacity) as s FROM rooms")->fetch_assoc(); $totalCapacity = $r2['s'] ? $r2['s'] : 0;
$totalStudents  = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='student'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warden Dashboard – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<div class="page-wrapper">
    <div class="page-title">
        Warden Dashboard
        <small>Welcome, <?= htmlspecialchars($user['name']) ?>!</small>
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="num"><?= $totalStudents ?></div>
            <div class="lbl">Total Students</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $totalRooms ?></div>
            <div class="lbl">Total Rooms</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $occupiedBeds ?>/<?= $totalCapacity ?></div>
            <div class="lbl">Beds Occupied</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $pendingLeaves ?></div>
            <div class="lbl">Pending Leaves</div>
        </div>
        <div class="stat-box">
            <div class="num"><?= $openComplaints ?></div>
            <div class="lbl">Open Complaints</div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">🏢 Warden Controls</div>
        <div class="dash-grid">
            <a href="view_leave_requests.php" class="dash-card">
                <div class="icon icon-orange">📅</div>
                <div class="label">Leave Management</div>
                <div class="title">Leave Requests</div>
            </a>
            <a href="view_complaints.php" class="dash-card">
                <div class="icon icon-red">📣</div>
                <div class="label">Complaints</div>
                <div class="title">View Complaints</div>
            </a>
            <a href="view_room.php" class="dash-card">
                <div class="icon icon-teal">🛏️</div>
                <div class="label">Rooms</div>
                <div class="title">View All Rooms</div>
            </a>
            <a href="view_students.php" class="dash-card">
                <div class="icon icon-blue">🎓</div>
                <div class="label">Students</div>
                <div class="title">Student List</div>
            </a>
        </div>
    </div>
</div>

</body>
</html>
