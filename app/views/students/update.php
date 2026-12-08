<section class="page-heading">
    <div>
        <p class="eyebrow">STUDENT DIRECTORY / ID #<?= e($student['id']) ?></p>
        <h1>Edit student</h1>
        <p class="page-subtitle">Update this student's information.</p>
    </div>
    <a class="btn btn-light back-button" href="<?= e($baseUrl) ?>students"><i class="bi bi-arrow-left"></i> Back to records</a>
</section>

<section class="content-card form-card">
    <div class="form-card-heading">
        <span class="form-heading-icon"><i class="bi bi-pencil-square"></i></span>
        <div><h2>Student information</h2><p>Fields marked with <span class="required-mark">*</span> are required.</p></div>
    </div>
    <?php if ($errors !== []): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Please review the following:</strong>
            <ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= e($baseUrl) ?>students/update/<?= e($student['id']) ?>" novalidate>
        <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
        <?php require __DIR__ . DIRECTORY_SEPARATOR . '_form_fields.php'; ?>
        <div class="form-actions">
            <a class="btn btn-light" href="<?= e($baseUrl) ?>students">Cancel</a>
            <button class="btn btn-primary app-button" type="submit"><i class="bi bi-check2"></i> Save changes</button>
        </div>
    </form>
</section>
