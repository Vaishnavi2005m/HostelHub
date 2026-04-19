<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireAnyRole(['admin', 'warden']);

$user = currentUser();
$dashboardLink = $user['role'] === 'admin' ? 'admin_dashboard.php' : 'warden_dashboard.php';

$students = $conn->query("
    SELECT u.id, u.name, u.email,
           r.room_number,
           (SELECT COUNT(*) FROM leave_requests WHERE student_id=u.id AND status='Pending') as pending_leaves
    FROM users u
    LEFT JOIN room_assignments ra ON ra.student_id = u.id
    LEFT JOIN rooms r ON ra.room_id = r.id
    WHERE u.role='student'
    ORDER BY u.name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="<?= $dashboardLink ?>" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Student List</div>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Room</th><th>Pending Leaves</th></tr>
                </thead>
                <tbody>
                <?php if ($students->num_rows === 0): ?>
                    <tr><td colspan="5" style="text-align:center; color:var(--text-light); padding:24px;">No students registered yet.</td></tr>
                <?php endif; ?>
                <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= $row['room_number'] ? htmlspecialchars($row['room_number']) : '<span style="color:var(--text-light)">Not assigned</span>' ?></td>
                        <td>
                            <?php if ($row['pending_leaves'] > 0): ?>
                                <span class="badge-status badge-pending"><?= $row['pending_leaves'] ?> pending</span>
                            <?php else: ?>
                                <span style="color:var(--text-light); font-size:0.83rem;">None</span>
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
