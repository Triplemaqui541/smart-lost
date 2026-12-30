<?php
class AuditLog
{
    public static function log(?int $userId, string $action, string $details = ''): void
    {
        $stmt = db()->prepare(
            'INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $action, mb_substr($details, 0, 255), client_ip()]);
    }

    public static function recent(int $limit = 200, string $action = ''): array
    {
        $sql = 'SELECT a.*, u.name AS user_name FROM audit_logs a
                LEFT JOIN users u ON u.id = a.user_id';
        $params = [];
        if ($action !== '') {
            $sql .= ' WHERE a.action = ?';
            $params[] = $action;
        }
        $sql .= ' ORDER BY a.id DESC LIMIT ' . (int)$limit;
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function actions(): array
    {
        return db()->query('SELECT DISTINCT action FROM audit_logs ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);
    }

    // Ripoti: IP zenye login nyingi zilizoshindwa ndani ya saa 24
    public static function failedByIp(): array
    {
        return db()->query(
            "SELECT ip_address, COUNT(*) AS total, MAX(created_at) AS last_try
             FROM audit_logs
             WHERE action = 'LOGIN_FAILED' AND created_at > (NOW() - INTERVAL 1 DAY)
             GROUP BY ip_address ORDER BY total DESC LIMIT 20"
        )->fetchAll();
    }

    public static function failedCount24h(): int
    {
        return (int)db()->query(
            "SELECT COUNT(*) FROM audit_logs WHERE action='LOGIN_FAILED' AND created_at > (NOW() - INTERVAL 1 DAY)"
        )->fetchColumn();
    }
}
