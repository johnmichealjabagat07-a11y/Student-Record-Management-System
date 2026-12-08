<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="first_name">First name <span class="required-mark">*</span></label>
        <input class="form-control" id="first_name" name="first_name" type="text" maxlength="100" autocomplete="given-name" required value="<?= e($student['first_name'] ?? '') ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="middle_name">Middle name <span class="optional-mark">Optional</span></label>
        <input class="form-control" id="middle_name" name="middle_name" type="text" maxlength="100" autocomplete="additional-name" value="<?= e($student['middle_name'] ?? '') ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="last_name">Last name <span class="required-mark">*</span></label>
        <input class="form-control" id="last_name" name="last_name" type="text" maxlength="100" autocomplete="family-name" required value="<?= e($student['last_name'] ?? '') ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="suffix">Suffix <span class="optional-mark">Optional</span></label>
        <input class="form-control" id="suffix" name="suffix" type="text" maxlength="20" placeholder="e.g. Jr." value="<?= e($student['suffix'] ?? '') ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="sex">Sex <span class="required-mark">*</span></label>
        <select class="form-select" id="sex" name="sex" required>
            <option value="">Select sex</option>
            <option value="Male" <?= ($student['sex'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= ($student['sex'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="birth_day">Birth date <span class="required-mark">*</span></label>
        <input class="form-control" id="birth_day" name="birth_day" type="date" max="<?= e(date('Y-m-d')) ?>" required value="<?= e($student['birth_day'] ?? '') ?>">
    </div>
</div>
