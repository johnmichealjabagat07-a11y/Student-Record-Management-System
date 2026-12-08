<?php
declare(strict_types=1);

final class Students extends Controller
{
    public function index(): void
    {
        $search = $_GET['search'] ?? '';
        $search = is_string($search) ? trim($search) : '';
        $model = new Student();

        $this->render('students/index', [
            'pageTitle' => 'Student Records',
            'students' => $model->all($search),
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->hasValidCsrfToken()) {
                $this->setFlash('danger', 'Your form session expired. Please try again.');
                $this->redirect('students/create');
            }

            [$student, $errors] = $this->validatedInput();
            if ($errors !== []) {
                $this->render('students/create', [
                    'pageTitle' => 'Add Student',
                    'student' => $student,
                    'errors' => $errors,
                    'csrfToken' => $this->csrfToken(),
                ]);
                return;
            }

            (new Student())->create($student);
            $this->setFlash('success', 'Student record added successfully.');
            $this->redirect('students');
        }

        $this->render('students/create', [
            'pageTitle' => 'Add Student',
            'student' => $this->emptyStudent(),
            'errors' => [],
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function update(int $id): void
    {
        $model = new Student();
        $existing = $model->find($id);
        if ($existing === null) {
            $this->notFound();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->hasValidCsrfToken()) {
                $this->setFlash('danger', 'Your form session expired. Please try again.');
                $this->redirect('students/update/' . $id);
            }

            [$student, $errors] = $this->validatedInput();
            if ($errors !== []) {
                $student['id'] = $id;
                $this->render('students/update', [
                    'pageTitle' => 'Edit Student',
                    'student' => $student,
                    'errors' => $errors,
                    'csrfToken' => $this->csrfToken(),
                ]);
                return;
            }

            $model->update($id, $student);
            $this->setFlash('success', 'Student record updated successfully.');
            $this->redirect('students');
        }

        $this->render('students/update', [
            'pageTitle' => 'Edit Student',
            'student' => $existing,
            'errors' => [],
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    public function delete(int $id): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->setFlash('danger', 'Your form session expired. Please try again.');
            $this->redirect('students');
        }

        if (!(new Student())->delete($id)) {
            $this->notFound('That student record has already been removed or does not exist.');
        }

        $this->setFlash('success', 'Student record deleted successfully.');
        $this->redirect('students');
    }

    private function validatedInput(): array
    {
        $fields = ['first_name', 'middle_name', 'last_name', 'suffix', 'sex', 'birth_day'];
        $student = [];
        $errors = [];

        foreach ($fields as $field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value)) {
                $errors[] = 'Please provide valid text for each student field.';
                $student[$field] = '';
                continue;
            }
            $student[$field] = trim($value);
        }

        foreach (['first_name' => 'First name', 'last_name' => 'Last name'] as $field => $label) {
            if ($student[$field] === '') {
                $errors[] = $label . ' is required.';
            } elseif ($this->characterLength($student[$field]) > 100) {
                $errors[] = $label . ' must be 100 characters or fewer.';
            }
        }

        if ($this->characterLength($student['middle_name']) > 100) {
            $errors[] = 'Middle name must be 100 characters or fewer.';
        }
        if ($this->characterLength($student['suffix']) > 20) {
            $errors[] = 'Suffix must be 20 characters or fewer.';
        }
        if (!in_array($student['sex'], ['Male', 'Female'], true)) {
            $errors[] = 'Select Male or Female for sex.';
        }

        $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $student['birth_day']);
        $dateErrors = DateTimeImmutable::getLastErrors();
        if (
            $student['birth_day'] === ''
            || $birthDate === false
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
            || ($birthDate !== false && $birthDate->format('Y-m-d') !== $student['birth_day'])
        ) {
            $errors[] = 'Enter a valid birth date.';
        } elseif ($birthDate > new DateTimeImmutable('today')) {
            $errors[] = 'Birth date cannot be in the future.';
        }

        return [$student, array_values(array_unique($errors))];
    }

    private function emptyStudent(): array
    {
        return [
            'first_name' => '',
            'middle_name' => '',
            'last_name' => '',
            'suffix' => '',
            'sex' => '',
            'birth_day' => '',
        ];
    }

    private function characterLength(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }

        $count = preg_match_all('/./us', $value);

        return $count === false ? PHP_INT_MAX : $count;
    }
}
