<?php
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false, // prepared statements halisi
                ]
            );
        } catch (PDOException $e) {
            error_log('DB error: ' . $e->getMessage());
            http_response_code(500);
            exit('Hitilafu ya mfumo. Jaribu tena baadaye.');
        }
    }
    return $pdo;
}
