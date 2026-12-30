<?php
class Student
{
    public static function all(string $q = ''): array
    {
        if ($q !== '') {
            $like = '%' . $q . '%';
            $stmt = db()->prepare(
                'SELECT * FROM students WHERE reg_no LIKE ? OR name LIKE ? OR course LIKE ? ORDER BY id DESC'
            );
            $stmt->execute([$like, $like, $like]);
        } else {
            $stmt = db()->query('SELECT * FROM students ORDER BY id DESC');
        }
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): array
    {
        $stmt = db()->prepare('SELECT * FROM students WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetchAll();
    }

    public static function count(): int
    {
        return (int)db()->query('SELECT COUNT(*) FROM students')->fetchColumn();
    }

    public static function create(array $d, int $by): int
    {
        $stmt = db()->prepare('INSERT INTO students (reg_no, name, email, course, created_by) VALUES (?,?,?,?,?)');
        $stmt->execute([$d['reg_no'], $d['name'], $d['email'], $d['course'], $by]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $stmt = db()->prepare('UPDATE students SET reg_no=?, name=?, email=?, course=? WHERE id=?');
        $stmt->execute([$d['reg_no'], $d['name'], $d['email'], $d['course'], $id]);
    }

    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM students WHERE id = ?')->execute([$id]);
    }
}
