<?php
// auth.php - Session guard helper
// Usage: require_once 'auth.php'; then call requireRole('admin') etc.

if (session_status() === PHP_SESSION_NONE) session_start();

function requireLogin() {
    if (empty($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header("Location: login.php?error=unauthorized");
        exit();
    }
}

function requireAnyRole(array $roles) {
    requireLogin();
    if (!in_array($_SESSION['role'], $roles)) {
        header("Location: login.php?error=unauthorized");
        exit();
    }
}

function currentUser() {
    return array(
        'id'    => isset($_SESSION['user_id'])  ? $_SESSION['user_id']  : null,
        'name'  => isset($_SESSION['name'])     ? $_SESSION['name']     : '',
        'email' => isset($_SESSION['email'])    ? $_SESSION['email']    : '',
        'role'  => isset($_SESSION['role'])     ? $_SESSION['role']     : '',
    );
}

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}
?>
