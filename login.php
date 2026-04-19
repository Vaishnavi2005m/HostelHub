<?php
require_once 'auth.php';
require_once 'db_connect.php';

// Redirect if already logged in
if (isLoggedIn()) { header("Location: index.php"); exit(); }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($conn, (isset($_POST['email']) ? $_POST['email'] : ''));
    $password = (isset($_POST['password']) ? $_POST['password'] : '');

    if ($email && $password) {
        $sql    = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name']    = $row['name'];
                $_SESSION['email']   = $row['email'];
                $_SESSION['role']    = $row['role'];

                if ($row['role'] === 'admin')        header("Location: admin_dashboard.php");
                elseif ($row['role'] === 'warden')   header("Location: warden_dashboard.php");
                else                                  header("Location: student_dashboard.php");
                exit();
            } else {
                $error = 'Incorrect password.';
            }
        } else {
            $error = 'No account found with that email.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}

$urlError = (isset($_GET['error']) ? $_GET['error'] : '');
if ($urlError === 'unauthorized') $error = 'You are not authorized to access that page.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – HostelHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-box">
        <div class="auth-logo">
            <span class="logo-icon">🏠</span>
            <h1>HostelHub</h1>
            <p>Hostel Management System</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required
                       value="<?= htmlspecialchars(isset($_POST['email']) ? $_POST['email'] : '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign In →</button>
        </form>

        <div class="auth-divider">Don't have an account? Contact your admin.</div>
    </div>
</div>
</body>
</html>
