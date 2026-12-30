<?php
// Inatengeneza OTP, inahifadhi hash yake tu (si code yenyewe)
function otp_create(int $userId): string
{
    $pdo = db();
    $pdo->prepare('UPDATE otp_codes SET used = 1 WHERE user_id = ? AND used = 0')->execute([$userId]);
    $code = (string)random_int(100000, 999999);
    $pdo->prepare(
        'INSERT INTO otp_codes (user_id, code_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE))'
    )->execute([$userId, password_hash($code, PASSWORD_DEFAULT), OTP_MINUTES]);
    return $code;
}

function otp_send(array $user, string $code): void
{
    if (DEV_MODE) {
        $_SESSION['dev_otp'] = $code; // kwa majaribio tu
        return;
    }
    // Production: sanidi SMTP/PHPMailer kwa uhakika zaidi
    $body = "OTP yako ni: $code\nInaisha baada ya " . OTP_MINUTES . " dakika. Usimpe mtu yeyote.";
    @mail($user['email'], APP_NAME . ' - OTP', $body, 'From: no-reply@secure-sms.local');
}

// Inarudisha: 'ok' | 'invalid' | 'locked' | 'expired'
function otp_verify(int $userId, string $code): string
{
    $pdo = db();
    $stmt = $pdo->prepare(
        'SELECT * FROM otp_codes WHERE user_id = ? AND used = 0 AND expires_at > NOW() ORDER BY id DESC LIMIT 1'
    );
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    if (!$row) {
        return 'expired';
    }
    if ((int)$row['attempts'] >= OTP_MAX_ATTEMPTS) {
        $pdo->prepare('UPDATE otp_codes SET used = 1 WHERE id = ?')->execute([$row['id']]);
        return 'locked';
    }
    $pdo->prepare('UPDATE otp_codes SET attempts = attempts + 1 WHERE id = ?')->execute([$row['id']]);
    if (password_verify($code, $row['code_hash'])) {
        $pdo->prepare('UPDATE otp_codes SET used = 1 WHERE id = ?')->execute([$row['id']]);
        return 'ok';
    }
    if ((int)$row['attempts'] + 1 >= OTP_MAX_ATTEMPTS) {
        $pdo->prepare('UPDATE otp_codes SET used = 1 WHERE id = ?')->execute([$row['id']]);
        return 'locked';
    }
    return 'invalid';
}
