<?php

// Include the current account details so changing its password or email invalidates a code.
function recoveryDigest(string $code, array $account): string
{
    return hash('sha256', implode("\0", [
        $code, $account['username'], $account['email'], $account['password_salted']
    ]));
}

function deliverRecoveryCode(string $recipient, string $body): bool
{
    $subject = 'Personal Expense Tracker password reset';
    $sender = getenv('CSC540_MAIL_FROM') ?: 'no-reply@expense-tracker.invalid';
    if (!filter_var($sender, FILTER_VALIDATE_EMAIL) || strpbrk($sender, "\r\n,") !== false) {
        return false;
    }
    $outbox = getenv('CSC540_RECOVERY_OUTBOX');
    if ($outbox === false || $outbox === '') {
        return function_exists('mail') && @mail($recipient, $subject, $body, ['From' => $sender]);
    }

    // An operator may configure a local development mailbox outside the web root.
    $directory = realpath($outbox);
    $webRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    if ($directory === false || !is_dir($directory) || $webRoot === false
        || str_starts_with(strtolower($directory . DIRECTORY_SEPARATOR), strtolower($webRoot . DIRECTORY_SEPARATOR))) {
        return false;
    }
    $file = $directory . DIRECTORY_SEPARATOR . 'CSC540-' . gmdate('Ymd-His') . '-' . bin2hex(random_bytes(12));
    $message = "To: $recipient\r\nFrom: $sender\r\nSubject: $subject\r\n"
        . 'Date: ' . gmdate(DATE_RFC2822) . "\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n$body\r\n";
    $temp = @tempnam($directory, 'csc540-');
    if ($temp === false) {
        return false;
    }
    try {
        return dirname($temp) === $directory
            && @file_put_contents($temp, $message) === strlen($message)
            && @rename($temp, $file . '.eml');
    } finally {
        if (is_file($temp)) {
            @unlink($temp);
        }
    }
}

function requestRecoveryCode(mysqli $db, string $username, string $email): void
{
    $find = $db->prepare(
        'SELECT cr.username, cr.password_salted, cr.reset_code_hash, cr.reset_expires_at, c.email
         FROM Credentials cr
         JOIN Users u ON u.user_id = cr.user_id
         JOIN Contacts c ON c.contact_id = u.contact_id
         WHERE cr.username = ? AND c.email = ?'
    );
    $find->bind_param('ss', $username, $email);
    $find->execute();
    $account = $find->get_result()->fetch_assoc();

    if (!$account || !filter_var($account['email'], FILTER_VALIDATE_EMAIL)
        || strpbrk($account['email'], "\r\n,") !== false) {
        return;
    }

    $code = strtoupper(bin2hex(random_bytes(12)));
    $digest = recoveryDigest($code, $account);
    // The conditional update also enforces a one-minute resend interval across browsers.
    $store = $db->prepare(
        'UPDATE Credentials SET reset_code_hash = ?, reset_expires_at = UTC_TIMESTAMP() + INTERVAL 15 MINUTE
         WHERE username = ? AND BINARY password_salted = ? AND reset_code_hash <=> ?
         AND (reset_expires_at IS NULL OR reset_expires_at <= UTC_TIMESTAMP() + INTERVAL 14 MINUTE)'
    );
    $store->bind_param('ssss', $digest, $account['username'], $account['password_salted'], $account['reset_code_hash']);
    $store->execute();
    if ($store->affected_rows !== 1) {
        return;
    }

    $displayCode = implode('-', str_split($code, 4));
    $body = "You requested a password reset for Personal Expense Tracker.\r\n\r\n"
        . "Recovery code: $displayCode\r\n\r\n"
        . "Enter this code on the Account Recovery page within 15 minutes.\r\n"
        . "If you did not request this reset, you can ignore this message.";
    try {
        $delivered = deliverRecoveryCode($account['email'], $body);
    } catch (ValueError $exception) {
        $delivered = false;
    }
    if (!$delivered) {
        // Keep any previously delivered code usable unless a later request has changed it.
        $restore = $db->prepare(
            'UPDATE Credentials SET reset_code_hash = ?, reset_expires_at = ?
             WHERE username = ? AND reset_code_hash = ?'
        );
        $restore->bind_param('ssss', $account['reset_code_hash'], $account['reset_expires_at'], $account['username'], $digest);
        $restore->execute();
        error_log('CSC540 password recovery: mail transport did not accept the message.');
    }
}

function resetPasswordWithCode(mysqli $db, string $username, string $code, string $password): bool
{
    $code = strtoupper(str_replace([' ', '-'], '', trim($code)));
    if (!preg_match('/\A[0-9A-F]{24}\z/', $code)) {
        return false;
    }

    $find = $db->prepare(
        'SELECT cr.username, cr.password_salted, cr.reset_code_hash, c.email
         FROM Credentials cr
         JOIN Users u ON u.user_id = cr.user_id
         JOIN Contacts c ON c.contact_id = u.contact_id
         WHERE cr.username = ? AND cr.reset_code_hash IS NOT NULL AND cr.reset_expires_at > UTC_TIMESTAMP()'
    );
    $find->bind_param('s', $username);
    $find->execute();
    $account = $find->get_result()->fetch_assoc();
    if (!$account || !hash_equals($account['reset_code_hash'], recoveryDigest($code, $account))) {
        return false;
    }

    $newHash = password_hash($password, PASSWORD_DEFAULT);
    // Consume the code and replace the password together, including on concurrent submissions.
    $use = $db->prepare(
        'UPDATE Credentials cr
         JOIN Users u ON u.user_id = cr.user_id
         JOIN Contacts c ON c.contact_id = u.contact_id
         SET cr.password_salted = ?, cr.reset_code_hash = NULL, cr.reset_expires_at = NULL
         WHERE cr.username = ? AND cr.reset_code_hash = ? AND cr.reset_expires_at > UTC_TIMESTAMP()
         AND BINARY cr.password_salted = ? AND BINARY c.email = ?'
    );
    $use->bind_param('sssss', $newHash, $account['username'], $account['reset_code_hash'],
        $account['password_salted'], $account['email']);
    $use->execute();
    return $use->affected_rows === 1;
}
