<?php
// topbar.php - Shared navigation bar
// $pageTitle and $dashboardLink must be set before including this file
$user = currentUser();
$roleBadge = ucfirst($user['role']);
?>
<nav class="topbar">
    <a href="<?= (isset($dashboardLink) ? $dashboardLink : 'login.php') ?>" class="topbar-brand">
        <span class="icon">🏠</span> HostelHub
    </a>
    <div class="topbar-user">
        <span>👤 <?= htmlspecialchars($user['name']) ?></span>
        <span class="badge"><?= $roleBadge ?></span>
        <a href="logout.php" class="logout-btn">🚪 Logout</a>
    </div>
</nav>
