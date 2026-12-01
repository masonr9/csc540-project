<?php
require_once __DIR__ . '/php/path.php';
session_start();
header('Cache-Control: no-store');

$step = ($_GET['step'] ?? '') === 'reset' ? 'reset' : 'request';
$error = '';
$notice = $_SESSION['recovery_notice'] ?? '';
unset($_SESSION['recovery_notice']);
$_SESSION['recovery_csrf'] ??= bin2hex(random_bytes(32));
$username = $_SESSION['recovery_username'] ?? '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted = static fn(string $field): string => is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
    $action = $posted('action');
    $username = trim($posted('username'));
    $step = $action === 'reset' ? 'reset' : 'request';
    $email = trim($posted('email'));
    if (!hash_equals($_SESSION['recovery_csrf'], $posted('csrf_token'))) {
        $error = 'Reopen Account Recovery and try again.';
    } elseif ($username === '' || strlen($username) > 255) {
        $error = 'Enter your username.';
    } elseif ($action === 'request' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255)) {
        $error = 'Enter a valid email address.';
    } elseif ($action === 'request' || $action === 'reset') {
        require_once __DIR__ . '/php/password_recovery.php';
        try {
            require __DIR__ . '/php/config.php';
            if ($action === 'request') {
                requestRecoveryCode($db_connection, $username, $email);
                $_SESSION['recovery_username'] = $username;
                $_SESSION['recovery_notice'] = 'If those details match an account, check its registered email for a recovery code. The code expires in 15 minutes.';
                header('Location: ' . BASE_URL . '/forgot_pass.php?step=reset', true, 303);
                exit;
            }

            $password = $posted('new_password');
            if (strlen($password) < 6 || strlen($password) > 72 || str_contains($password, "\0")) {
                $error = 'Use a password at least 6 characters long and no longer than 72 bytes.';
            } elseif ($password !== $posted('confirm_password')) {
                $error = 'The new passwords do not match.';
            } elseif (!resetPasswordWithCode($db_connection, $username, $posted('code'), $password)) {
                $error = 'That code is invalid or has expired. Request a new code.';
            } else {
                $_SESSION = [];
                session_regenerate_id(true);
                $_SESSION['message'] = 'Password updated. Log in with your new password.';
                header('Location: ' . BASE_URL . '/', true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $exception) {
            error_log('CSC540 password recovery database error: ' . $exception->getCode());
            $error = 'Account recovery is temporarily unavailable. Please try again.';
        }
    } else {
        $error = 'Choose a recovery option and try again.';
    }
}

function recoveryEscape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head><?php include __DIR__ . '/include/head.php'; ?></head>
<body>
<?php include __DIR__ . '/include/header.php'; ?>
<main class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-7 col-lg-5">
            <h1>Account Recovery</h1>
            <?php if ($notice): ?><p class="alert alert-info" role="status"><?= recoveryEscape($notice) ?></p><?php endif; ?>
            <?php if ($error): ?><p class="alert alert-danger" role="alert"><?= recoveryEscape($error) ?></p><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="<?= $step ?>">
                <input type="hidden" name="csrf_token" value="<?= recoveryEscape($_SESSION['recovery_csrf']) ?>">
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" id="username" name="username" autocomplete="username" maxlength="255" value="<?= recoveryEscape($username) ?>" required>
                </div>
                <?php if ($step === 'request'): ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Registered email address</label>
                        <input class="form-control" type="email" id="email" name="email" autocomplete="email" maxlength="255" value="<?= recoveryEscape($email) ?>" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Send recovery code</button>
                <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label" for="code">Recovery code</label>
                        <input class="form-control" id="code" name="code" autocomplete="one-time-code" autocapitalize="characters" spellcheck="false" maxlength="40" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new_password">New password</label>
                        <input class="form-control" type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="confirm_password">Confirm new password</label>
                        <input class="form-control" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="6" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Reset password</button>
                <?php endif; ?>
            </form>
            <p class="mt-3">
                <?php if ($step === 'request'): ?>
                    <a href="?step=reset">I already have a code</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/forgot_pass.php">Request another code</a>
                <?php endif; ?>
                &middot; <a href="<?= BASE_URL ?>/">Back to login</a>
            </p>
        </div>
    </div>
</main>
<?php include __DIR__ . '/include/footer.php'; ?>
</body>
</html>
