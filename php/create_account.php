<?php
require_once __DIR__ . '/path.php';
session_start();

function signupError(string $message, array $values = []): void
{
    $_SESSION['signup_error'] = $message;
    $_SESSION['signup_values'] = $values;
    header('Location: ' . BASE_URL . '/create_account.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/create_account.php');
    exit;
}
if (empty($_SESSION['signup_csrf']) || !is_string($_POST['csrf_token'] ?? null)
    || !hash_equals($_SESSION['signup_csrf'], $_POST['csrf_token'])) {
    signupError('Reopen the Create Account form and try again.');
}

$values = [];
foreach (['first_name', 'last_name', 'email', 'phone', 'username', 'street', 'street_additional', 'city', 'state', 'zip'] as $field) {
    $value = $_POST[$field] ?? '';
    if (!is_string($value) || mb_strlen($value, 'UTF-8') > 255) {
        signupError('Each contact and username field can contain up to 255 characters.');
    }
    $values[$field] = trim($value);
}
foreach (['first_name', 'last_name', 'email', 'phone', 'username'] as $required) {
    if ($values[$required] === '') {
        signupError('Enter your name, email, phone number, and username.', $values);
    }
}
if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    signupError('Enter a valid email address.', $values);
}
$password = $_POST['password'] ?? '';
if (!is_string($password) || mb_strlen($password, 'UTF-8') < 6 || strlen($password) > 72 || str_contains($password, "\0")) {
    signupError('Use a password at least 6 characters long and no longer than 72 bytes.', $values);
}
if ($values['zip'] !== '' && (!ctype_digit($values['zip']) || (int) $values['zip'] > 2147483647)) {
    signupError('Enter a numeric ZIP code, or leave it blank.', $values);
}
$postCode = $values['zip'] === '' ? null : (int) $values['zip'];
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/config.php';
if (!isset($db_connection) || !($db_connection instanceof mysqli)) {
    signupError('Unable to create your account right now. Please try again.', $values);
}
try {
    $db_connection->begin_transaction();
    $contact = $db_connection->prepare(
        'INSERT INTO Contacts (first_name, last_name, email, phone, street_1, street_2, city, state_code, post_code)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $contact->bind_param('ssssssssi', $values['first_name'], $values['last_name'], $values['email'], $values['phone'],
        $values['street'], $values['street_additional'], $values['city'], $values['state'], $postCode);
    $contact->execute();
    $contactId = $contact->insert_id;

    $user = $db_connection->prepare('INSERT INTO Users (contact_id, role_id) VALUES (?, 2)');
    $user->bind_param('i', $contactId);
    $user->execute();
    $userId = $user->insert_id;

    // The username primary key decides between simultaneous signups for the same name.
    $credential = $db_connection->prepare('INSERT INTO Credentials (user_id, username, password_salted) VALUES (?, ?, ?)');
    $credential->bind_param('iss', $userId, $values['username'], $passwordHash);
    $credential->execute();
    $db_connection->commit();
} catch (mysqli_sql_exception $exception) {
    $db_connection->rollback();
    if ((int) $exception->getCode() === 1062) {
        signupError('Username already exists. Please choose a different username.', $values);
    }
    error_log('CSC540 signup database error: ' . $exception->getCode());
    signupError('Unable to create your account right now. Please try again.', $values);
}

unset($_SESSION['signup_csrf'], $_SESSION['signup_error'], $_SESSION['signup_values'], $_SESSION['error']);
$_SESSION['message'] = 'Account created successfully. You can now log in.';
header('Location: ' . BASE_URL . '/index.php', true, 303);
exit;
