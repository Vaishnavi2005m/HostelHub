<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('admin');

$user = currentUser();
$dashboardLink = 'admin_dashboard.php';
$message = ''; $msgType = '';

// Add room
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $room_number = clean($conn, (isset($_POST['room_number']) ? $_POST['room_number'] : ''));
    $capacity    = isset($_POST['capacity']) ? (int)$_POST['capacity'] : 0;

    if (!$room_number || $capacity < 1) {
        $message = 'Room number and valid capacity are required.'; $msgType = 'error';
    } else {
        $check = $conn->query("SELECT id FROM rooms WHERE room_number='$room_number' LIMIT 1");
        if ($check->num_rows > 0) {
            $message = "Room $room_number already exists."; $msgType = 'error';
        } else {
            $conn->query("INSERT INTO rooms (room_number, capacity, occupied) VALUES ('$room_number', $capacity, 0)");
            $message = "✅ Room $room_number added successfully."; $msgType = 'success';
        }
    }
}

// Delete room
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $rid = (int)$_GET['delete'];
    $conn->query("DELETE FROM rooms WHERE id=$rid");
    $message = 'Room deleted.'; $msgType = 'success';
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Manage Rooms</div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Add Room Form -->
    <div class="card" style="max-width:500px; margin-bottom:28px;">
        <div class="card-title">➕ Add New Room</div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Room Number</label>
                <input type="text" name="room_number" class="form-control" placeholder="e.g. A-101" required>
            </div>
            <div class="form-group">
                <label>Capacity (beds)</label>
                <input type="number" name="capacity" class="form-control" placeholder="e.g. 3" min="1" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Room</button>
        </form>
    </div>

    <!-- Room List -->
    <div class="card">
        <div class="card-title">All Rooms</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Room Number</th><th>Capacity</th><th>Occupied</th><th>Available</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if ($rooms->num_rows === 0): ?>
                    <tr><td colspan="6" style="text-align:center; color:var(--text-light); padding:24px;">No rooms added yet.</td></tr>
                <?php endif; ?>
                <?php while ($row = $rooms->fetch_assoc()):
                    $available = $row['capacity'] - $row['occupied'];
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><strong><?= htmlspecialchars($row['room_number']) ?></strong></td>
                        <td><?= $row['capacity'] ?></td>
                        <td><?= $row['occupied'] ?></td>
                        <td>
                            <span class="badge-status badge-<?= $available > 0 ? 'approved' : 'rejected' ?>">
                                <?= $available > 0 ? "$available beds free" : 'Full' ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete Room <?= htmlspecialchars($row['room_number']) ?>?')">Delete</a>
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
