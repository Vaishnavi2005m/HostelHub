<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireAnyRole(['admin', 'warden']);

$user = currentUser();
$dashboardLink = $user['role'] === 'admin' ? 'admin_dashboard.php' : 'warden_dashboard.php';

$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Rooms – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="<?= $dashboardLink ?>" class="back-link">← Back to Dashboard</a>
    <div class="page-title">All Rooms</div>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Room Number</th><th>Capacity</th><th>Occupied</th><th>Availability</th></tr>
                </thead>
                <tbody>
                <?php if ($rooms->num_rows === 0): ?>
                    <tr><td colspan="5" style="text-align:center; color:var(--text-light); padding:24px;">No rooms found.</td></tr>
                <?php endif; ?>
                <?php while ($row = $rooms->fetch_assoc()):
                    $available = $row['capacity'] - $row['occupied'];
                    $pct = $row['capacity'] > 0 ? round(($row['occupied'] / $row['capacity']) * 100) : 0;
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><strong><?= htmlspecialchars($row['room_number']) ?></strong></td>
                        <td><?= $row['capacity'] ?></td>
                        <td><?= $row['occupied'] ?></td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="flex:1; background:#e2e8f0; border-radius:20px; height:8px; overflow:hidden;">
                                    <div style="width:<?= $pct ?>%; background:<?= $pct >= 100 ? '#ef4444' : '#10b981' ?>; height:100%; border-radius:20px;"></div>
                                </div>
                                <span class="badge-status badge-<?= $available > 0 ? 'approved' : 'rejected' ?>" style="white-space:nowrap;">
                                    <?= $available > 0 ? "$available free" : 'Full' ?>
                                </span>
                            </div>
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
