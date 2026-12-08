<?php
declare(strict_types=1);

final class Student extends Model
{
    public function statistics(): array
    {
        $statement = $this->database()->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(sex = 'Male'), 0) AS male,
                    COALESCE(SUM(sex = 'Female'), 0) AS female
             FROM students"
        );

        return $statement->fetch() ?: ['total' => 0, 'male' => 0, 'female' => 0];
    }

    public function recent(int $limit = 5): array
    {
        $limit = max(1, min($limit, 20));
        $statement = $this->database()->prepare(
            'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at
             FROM students ORDER BY created_at DESC, id DESC LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function all(string $search = ''): array
    {
        $sql = 'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at
                FROM students';
        $statement = $this->database()->prepare(
            $sql . ($search === ''
                ? ' ORDER BY created_at DESC, id DESC'
                : " WHERE first_name LIKE :first_search ESCAPE '=' OR last_name LIKE :last_search ESCAPE '='
                   ORDER BY created_at DESC, id DESC")
        );

        if ($search !== '') {
            $literalSearch = strtr($search, ['=' => '==', '%' => '=%', '_' => '=_']);
            $statement->bindValue(':first_search', '%' . $literalSearch . '%', PDO::PARAM_STR);
            $statement->bindValue(':last_search', '%' . $literalSearch . '%', PDO::PARAM_STR);
        }

        $statement->execute();

        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->database()->prepare(
            'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at, updated_at
             FROM students WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $student = $statement->fetch();

        return $student === false ? null : $student;
    }

    public function create(array $student): void
    {
        $statement = $this->database()->prepare(
            'INSERT INTO students (first_name, middle_name, last_name, suffix, sex, birth_day)
             VALUES (:first_name, :middle_name, :last_name, :suffix, :sex, :birth_day)'
        );
        $statement->execute($this->parameters($student));
    }

    public function update(int $id, array $student): void
    {
        $statement = $this->database()->prepare(
            'UPDATE students SET first_name = :first_name, middle_name = :middle_name,
             last_name = :last_name, suffix = :suffix, sex = :sex, birth_day = :birth_day
             WHERE id = :id'
        );
        $parameters = $this->parameters($student);
        $parameters['id'] = $id;
        $statement->execute($parameters);
    }

    public function delete(int $id): bool
    {
        $statement = $this->database()->prepare('DELETE FROM students WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    private function parameters(array $student): array
    {
        return [
            'first_name' => $student['first_name'],
            'middle_name' => $student['middle_name'] === '' ? null : $student['middle_name'],
            'last_name' => $student['last_name'],
            'suffix' => $student['suffix'] === '' ? null : $student['suffix'],
            'sex' => $student['sex'],
            'birth_day' => $student['birth_day'],
        ];
    }
}
