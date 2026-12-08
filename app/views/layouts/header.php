<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#12233f">
    <title><?= e($pageTitle ?? 'Student Record Management System') ?> | Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e($baseUrl) ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <header class="topbar">
        <button class="sidebar-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="app-sidebar">
            <i class="bi bi-list"></i>
        </button>
        <a class="brand-compact" href="<?= e($baseUrl) ?>">
            <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
            <span>Student Records</span>
        </a>
        <div class="topbar-right">
            <span class="topbar-caption">School Administration</span>
            <span class="admin-avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span>
        </div>
    </header>
    <div class="app-layout">
