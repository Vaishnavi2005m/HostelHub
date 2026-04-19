<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('student');

$user = currentUser();
$dashboardLink = 'student_dashboard.php';
$sid = (int)$user['id'];
$message = ''; $msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject     = clean($conn, (isset($_POST['subject']) ? $_POST['subject'] : ''));
    $description = clean($conn, (isset($_POST['description']) ? $_POST['description'] : ''));

    if (!$subject || !$description) {
        $message = 'All fields are required.'; $msgType = 'error';
    } else {
        $sql = "INSERT INTO complaints (student_id, subject, description, status, submitted_at)
                VALUES ($sid, '$subject', '$description', 'Open', NOW())";
        if ($conn->query($sql)) {
            $message = '✅ Complaint submitted. Our team will look into it shortly.'; $msgType = 'success';
        } else {
            $message = 'Error: ' . $conn->error; $msgType = 'error';
        }
    }
}

// Student's own complaints
$myComplaints = $conn->query("SELECT * FROM complaints WHERE student_id=$sid ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'topbar.php'; ?>
<div class="page-wrapper">
    <a href="student_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Complaints</div>

    <div class="card" style="max-width:540px; margin-bottom:28px;">
        <div class="card-title">📣 New Complaint</div>
        <?php if ($message): ?>
            <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control" placeholder="e.g. Water supply issue" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe the issue in detail..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Submit Complaint</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">My Complaint History</div>
        <?php if ($myComplaints->num_rows > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>#</th><th>Subject</th><th>Description</th><th>Status</th><th>Submitted</th></tr>
                </thead>
                <tbody>
                <?php while ($row = $myComplaints->fetch_assoc()):
                    $sc = $row['status'] === 'Resolved' ? 'resolved' : 'open';
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['subject']) ?></td>
                        <td><?= htmlspecialchars(substr($row['description'], 0, 60)) ?>...</td>
                        <td><span class="badge-status badge-<?= $sc ?>"><?= $row['status'] ?></span></td>
                        <td><?= htmlspecialchars((isset($row['submitted_at']) ? $row['submitted_at'] : '-')) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p style="color:var(--text-light); font-size:0.9rem;">No complaints submitted yet.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
