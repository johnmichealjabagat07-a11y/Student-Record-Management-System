<section class="page-heading">
    <div>
        <p class="eyebrow">OVERVIEW</p>
        <h1>Dashboard</h1>
        <p class="page-subtitle">A clear view of your school's student records.</p>
    </div>
    <a class="btn btn-primary app-button" href="<?= e($baseUrl) ?>students/create">
        <i class="bi bi-plus-lg"></i> Add student
    </a>
</section>

<section class="stats-grid" aria-label="Student statistics">
    <article class="stat-card stat-card-primary">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-label">Total students</div>
        <div class="stat-value"><?= e(number_format((int) $statistics['total'])) ?></div>
        <div class="stat-note">Registered student records</div>
    </article>
    <article class="stat-card">
        <div class="stat-icon stat-icon-blue"><i class="bi bi-gender-male"></i></div>
        <div class="stat-label">Male students</div>
        <div class="stat-value"><?= e(number_format((int) $statistics['male'])) ?></div>
        <div class="stat-note">Based on recorded student data</div>
    </article>
    <article class="stat-card">
        <div class="stat-icon stat-icon-violet"><i class="bi bi-gender-female"></i></div>
        <div class="stat-label">Female students</div>
        <div class="stat-value"><?= e(number_format((int) $statistics['female'])) ?></div>
        <div class="stat-note">Based on recorded student data</div>
    </article>
</section>

<section class="content-card">
    <div class="section-heading">
        <div>
            <h2>Recently added</h2>
            <p>The latest student records in your system.</p>
        </div>
        <a class="text-link" href="<?= e($baseUrl) ?>students">View all <i class="bi bi-arrow-right"></i></a>
    </div>
    <?php if ($recentStudents === []): ?>
        <div class="empty-state">
            <span class="empty-state-icon"><i class="bi bi-person-lines-fill"></i></span>
            <h3>No student records yet</h3>
            <p>Add your first student to start building the register.</p>
            <a class="btn btn-primary app-button" href="<?= e($baseUrl) ?>students/create">Add a student</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table app-table align-middle mb-0">
                <thead><tr><th>Student</th><th>Sex</th><th>Birth date</th><th>Date added</th></tr></thead>
                <tbody>
                <?php foreach ($recentStudents as $student): ?>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <span class="student-avatar"><?= e(strtoupper(substr($student['first_name'], 0, 1))) ?></span>
                                <div><strong><?= e(studentFullName($student)) ?></strong><small>Student ID #<?= e($student['id']) ?></small></div>
                            </div>
                        </td>
                        <td><?= e($student['sex']) ?></td>
                        <td><?= e(date('M j, Y', strtotime($student['birth_day']))) ?></td>
                        <td><?= e(date('M j, Y', strtotime($student['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
