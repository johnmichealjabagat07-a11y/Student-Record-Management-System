<?php
$basePath = Config::basePath();
$currentPath = rawurldecode($currentPath);
$routePath = $basePath !== '' && str_starts_with($currentPath, $basePath)
    ? substr($currentPath, strlen($basePath))
    : $currentPath;
$routePath = '/' . trim($routePath, '/');
$routePath = $routePath === '/' ? '/' : rtrim($routePath, '/');
?>
<div class="sidebar-backdrop" aria-hidden="true"></div>
<aside class="sidebar" id="app-sidebar">
    <a class="brand" href="<?= e($baseUrl) ?>">
        <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
        <span class="brand-copy"><strong>Student Records</strong><small>Management System</small></span>
    </a>
    <div class="nav-label">WORKSPACE</div>
    <nav class="side-navigation" aria-label="Main navigation">
        <a class="side-link <?= $routePath === '/' ? 'active' : '' ?>" href="<?= e($baseUrl) ?>">
            <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
        </a>
        <a class="side-link <?= str_starts_with($routePath, '/students') ? 'active' : '' ?>" href="<?= e($baseUrl) ?>students">
            <i class="bi bi-people"></i><span>Student Records</span>
        </a>
        <a class="side-link side-link-action" href="<?= e($baseUrl) ?>students/create">
            <i class="bi bi-person-plus"></i><span>Add Student</span>
        </a>
    </nav>
    <div class="sidebar-bottom">
        <div class="school-badge"><i class="bi bi-shield-check"></i></div>
        <div><strong>School Admin</strong><span>Records workspace</span></div>
    </div>
</aside>
<main class="main-content">
    <div class="content-inner">
        <?php foreach ($flashMessages as $message): ?>
            <?php $alertType = in_array($message['type'] ?? '', ['success', 'danger', 'warning', 'info'], true) ? $message['type'] : 'info'; ?>
            <div class="alert alert-<?= e($alertType) ?> alert-dismissible fade show app-alert" role="status">
                <?= e($message['message'] ?? '') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss message"></button>
            </div>
        <?php endforeach; ?>
