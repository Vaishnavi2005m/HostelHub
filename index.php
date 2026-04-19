<?php
require_once 'auth.php';
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role === 'admin')   header("Location: admin_dashboard.php");
    elseif ($role === 'warden') header("Location: warden_dashboard.php");
    else                     header("Location: student_dashboard.php");
} else {
    header("Location: login.php");
}
exit();
?>
