<section class="content-card error-card">
    <span class="empty-state-icon"><i class="bi bi-exclamation-circle"></i></span>
    <p class="eyebrow">REQUEST UNAVAILABLE</p>
    <h1><?= e($pageTitle ?? 'Error') ?></h1>
    <p class="page-subtitle"><?= e($errorMessage ?? 'The requested item could not be found.') ?></p>
    <a class="btn btn-primary app-button mt-3" href="<?= e($baseUrl) ?>students">Return to student records</a>
</section>
