<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('student');

$user = currentUser();
$dashboardLink = 'student_dashboard.php';
$sid = (int)$user['id'];
$message = ''; $msgType = '';

// Check if already has a room
$existing = $conn->query("SELECT r.room_number FROM room_assignments ra JOIN rooms r ON ra.room_id=r.id WHERE ra.student_id=$sid LIMIT 1")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existing) {
    $room_id = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;

    // Check capacity
    $check = $conn->query("SELECT * FROM rooms WHERE id=$room_id AND occupied < capacity LIMIT 1")->fetch_assoc();
    if ($check) {
        $conn->query("INSERT INTO room_assignments (student_id, room_id) VALUES ($sid, $room_id)");
        $conn->query("UPDATE rooms SET occupied = occupied + 1 WHERE id=$room_id");
        $message = '✅ Room booked successfully! Room ' . $check['room_number']; $msgType = 'success';
        $existing = ['room_number' => $check['room_number']];
    } else {
        $message = 'Room is no longer available. Please try another.'; $msgType = 'error';
    }
}

$rooms = $conn->query("SELECT * FROM rooms WHERE occupied < capacity ORDER BY room_number");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Room – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<div class="page-wrapper">
    <a href="student_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Book a Room</div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($existing): ?>
        <div class="card" style="max-width:480px;">
            <div class="alert alert-info">🏠 You are currently assigned to <strong>Room <?= htmlspecialchars($existing['room_number']) ?></strong>.</div>
            <p style="color:var(--text-mid); font-size:0.9rem;">You already have a room assignment. Please contact the warden if you need to change rooms.</p>
        </div>
    <?php else: ?>
        <div class="card" style="max-width:480px;">
            <div class="card-title">🛏️ Available Rooms</div>
            <?php if ($rooms->num_rows > 0): ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Select Room</label>
                        <select name="room_id" class="form-control" required>
                            <option value="">-- Choose a room --</option>
                            <?php while ($r = $rooms->fetch_assoc()): ?>
                                <option value="<?= $r['id'] ?>">
                                    Room <?= htmlspecialchars($r['room_number']) ?> — <?= $r['capacity'] - $r['occupied'] ?> bed(s) available (Capacity: <?= $r['capacity'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Book Room</button>
                </form>
            <?php else: ?>
                <div class="alert alert-error">No rooms are available at the moment. Please contact the warden.</div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
