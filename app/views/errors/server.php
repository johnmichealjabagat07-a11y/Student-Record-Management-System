<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Temporarily unavailable | Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(Config::baseUrl()) ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="server-error-page">
    <main class="server-error-card">
        <span class="empty-state-icon"><i class="bi bi-exclamation-circle"></i></span>
        <p class="eyebrow">TEMPORARILY UNAVAILABLE</p>
        <h1>We couldn't load this page</h1>
        <p class="page-subtitle">Please check that the database is running and configured, then try again.</p>
        <a class="btn btn-primary app-button mt-3" href="<?= e(Config::baseUrl()) ?>">Try again</a>
    </main>
</body>
</html>
