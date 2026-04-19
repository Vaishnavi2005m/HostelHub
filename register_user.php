<?php
require_once 'auth.php';
require_once 'db_connect.php';
requireRole('admin');

$user = currentUser();
$dashboardLink = 'admin_dashboard.php';
$message = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean($conn, (isset($_POST['name']) ? $_POST['name'] : ''));
    $email    = clean($conn, (isset($_POST['email']) ? $_POST['email'] : ''));
    $role     = clean($conn, (isset($_POST['role']) ? $_POST['role'] : ''));
    $password = (isset($_POST['password']) ? $_POST['password'] : '');
    $confirm  = (isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '');

    $allowedRoles = ['student', 'warden', 'admin'];

    if (!$name || !$email || !$role || !$password) {
        $message = 'All fields are required.'; $msgType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email address.'; $msgType = 'error';
    } elseif (!in_array($role, $allowedRoles)) {
        $message = 'Invalid role selected.'; $msgType = 'error';
    } elseif (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters.'; $msgType = 'error';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match.'; $msgType = 'error';
    } else {
        // Check duplicate email
        $check = $conn->query("SELECT id FROM users WHERE email='$email' LIMIT 1");
        if ($check->num_rows > 0) {
            $message = 'An account with this email already exists.'; $msgType = 'error';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql  = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hash', '$role')";
            if ($conn->query($sql)) {
                $message = "✅ Account created successfully for $name ($role)."; $msgType = 'success';
            } else {
                $message = 'Database error: ' . $conn->error; $msgType = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<div class="page-wrapper">
    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="page-title">Register New User</div>

    <div class="card" style="max-width:520px;">
        <div class="card-title">👤 Create Account</div>

        <?php if ($message): ?>
            <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="register_user.php">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Riya Sharma" required
                       value="<?= htmlspecialchars(isset($_POST['name']) ? $_POST['name'] : '') ?>">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="user@example.com" required
                       value="<?= htmlspecialchars(isset($_POST['email']) ? $_POST['email'] : '') ?>">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Select Role --</option>
                    <option value="student" <?= (isset($_POST['role']) ? $_POST['role'] : '') === 'student' ? 'selected' : '' ?>>Student</option>
                    <option value="warden"  <?= (isset($_POST['role']) ? $_POST['role'] : '') === 'warden'  ? 'selected' : '' ?>>Warden</option>
                    <option value="admin"   <?= (isset($_POST['role']) ? $_POST['role'] : '') === 'admin'   ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>
    </div>
</div>

</body>
</html>
