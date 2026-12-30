<?php
class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = db()->prepare(
            'SELECT *, (locked_until IS NOT NULL AND locked_until > NOW()) AS is_locked
             FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function count(): int
    {
        return (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public static function create(string $name, string $email, string $password, string $role = 'student'): int
    {
        $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT), $role]);
        return (int)db()->lastInsertId();
    }

    // Inaongeza jaribio lililoshindwa; inafunga akaunti ikifika kikomo. Inarudisha true kama imefungwa.
    public static function registerFailure(array $user): bool
    {
        $attempts = (int)$user['failed_attempts'] + 1;
        if ($attempts >= MAX_ATTEMPTS) {
            $stmt = db()->prepare(
                'UPDATE users SET failed_attempts = 0, locked_until = DATE_ADD(NOW(), INTERVAL ? MINUTE) WHERE id = ?'
            );
            $stmt->execute([LOCK_MINUTES, $user['id']]);
            return true;
        }
        db()->prepare('UPDATE users SET failed_attempts = ? WHERE id = ?')->execute([$attempts, $user['id']]);
        return false;
    }

    public static function unlock(int $id): void
    {
        db()->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?')->execute([$id]);
    }

    public static function all(): array
    {
        return db()->query(
            'SELECT id, name, email, role, failed_attempts, created_at,
                    (locked_until IS NOT NULL AND locked_until > NOW()) AS is_locked
             FROM users ORDER BY id'
        )->fetchAll();
    }

    public static function setRole(int $id, string $role): void
    {
        db()->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
    }
}
