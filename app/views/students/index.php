<section class="page-heading">
    <div>
        <p class="eyebrow">DIRECTORY</p>
        <h1>Student records</h1>
        <p class="page-subtitle">Search, review, and manage registered students.</p>
    </div>
    <a class="btn btn-primary app-button" href="<?= e($baseUrl) ?>students/create">
        <i class="bi bi-plus-lg"></i> Add student
    </a>
</section>

<section class="content-card">
    <div class="section-heading records-heading">
        <div>
            <h2>All students <span class="count-pill"><?= e(count($students)) ?></span></h2>
            <p><?= $search !== '' ? 'Matching first or last names for "' . e($search) . '".' : 'Browse and maintain the student register.' ?></p>
        </div>
        <form class="search-form" method="get" action="<?= e($baseUrl) ?>students" role="search">
            <label class="visually-hidden" for="student-search">Search by first or last name</label>
            <div class="search-input-wrap">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input id="student-search" class="form-control" type="search" name="search" value="<?= e($search) ?>" placeholder="Search students">
            </div>
            <button class="btn btn-outline-secondary search-button" type="submit">Search</button>
            <?php if ($search !== ''): ?>
                <a class="btn btn-light search-clear" href="<?= e($baseUrl) ?>students">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($students === []): ?>
        <div class="empty-state">
            <span class="empty-state-icon"><i class="bi bi-search"></i></span>
            <h3><?= $search === '' ? 'No students registered' : 'No matching students' ?></h3>
            <p><?= $search === '' ? 'Add a student record to get started.' : 'Try another first or last name, or clear your search.' ?></p>
            <?php if ($search === ''): ?>
                <a class="btn btn-primary app-button" href="<?= e($baseUrl) ?>students/create">Add a student</a>
            <?php else: ?>
                <a class="btn btn-outline-secondary" href="<?= e($baseUrl) ?>students">Clear search</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table app-table align-middle">
                <thead>
                <tr><th>Student</th><th>Sex</th><th>Birth date</th><th>Date created</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <span class="student-avatar"><?= e(strtoupper(substr($student['first_name'], 0, 1))) ?></span>
                                <div><strong><?= e(studentFullName($student)) ?></strong><small>ID #<?= e($student['id']) ?></small></div>
                            </div>
                        </td>
                        <td><span class="sex-badge"><?= e($student['sex']) ?></span></td>
                        <td><?= e(date('M j, Y', strtotime($student['birth_day']))) ?></td>
                        <td><?= e(date('M j, Y', strtotime($student['created_at']))) ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="icon-button" href="<?= e($baseUrl) ?>students/update/<?= e($student['id']) ?>" aria-label="Edit <?= e(studentFullName($student)) ?>" title="Edit student">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="<?= e($baseUrl) ?>students/delete/<?= e($student['id']) ?>" data-confirm="Delete this student record? This action cannot be undone.">
                                    <input type="hidden" name="_csrf_token" value="<?= e($this->csrfToken()) ?>">
                                    <button class="icon-button icon-button-danger" type="submit" aria-label="Delete <?= e(studentFullName($student)) ?>" title="Delete student">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="table-footnote">Showing <?= e(count($students)) ?> student<?= count($students) === 1 ? '' : 's' ?></div>
    <?php endif; ?>
</section>
