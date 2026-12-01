<?php
/**
 * create account Page
 *
 * @author    Joshua Connor <connorj4@southernct.edu>
 * @copyright 2026 
 * @date      2026-02-24
 * @version   1.0
 */

require_once __DIR__ . '/php/path.php';
session_start();
header('Cache-Control: no-store');
$_SESSION['signup_csrf'] ??= bin2hex(random_bytes(32));
$error = $_SESSION['signup_error'] ?? '';
$values = $_SESSION['signup_values'] ?? [];
unset($_SESSION['signup_error'], $_SESSION['signup_values']);

function signupValue(array $values, string $field): string
{
    return htmlspecialchars($values[$field] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>
<!doctype html>
<html lang="en">
  <head>
    <?php include_once "./include/head.php"; ?>
  </head>
  <body>
    <?php include_once "./include/header.php"; ?>
    <main role="main" class="container">
      <div class="row justify-content-sm-center">
        <div class="col-sm-4">
          <h1>Create Account</h1>
          <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
          <?php endif; ?>
          <form action="./php/create_account.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['signup_csrf'] ?>">
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="first_name" placeholder="Enter First Name" name="first_name" autocomplete="given-name" maxlength="255" value="<?= signupValue($values, 'first_name') ?>" required>
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="last_name" placeholder="Enter Last Name" name="last_name" autocomplete="family-name" maxlength="255" value="<?= signupValue($values, 'last_name') ?>" required>
            </div>
            <div class="input-group mb-3">
              <input type="email" class="form-control" id="email" placeholder="Enter Email Address" name="email" autocomplete="email" maxlength="255" value="<?= signupValue($values, 'email') ?>" required>
            </div>
            <div class="input-group mb-3">
              <input type="tel" class="form-control" id="phone" placeholder="Enter Phone Number" name="phone" autocomplete="tel" maxlength="255" value="<?= signupValue($values, 'phone') ?>" required>
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="username" placeholder="Enter username" name="username" autocomplete="username" maxlength="255" value="<?= signupValue($values, 'username') ?>" required>
            </div>
            <div class="input-group mb-3">
              <input type="password" class="form-control" id="password" placeholder="Password (at least 6 characters)" name="password" autocomplete="new-password" minlength="6" required>
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="street" placeholder="Street address (optional)" name="street" maxlength="255" value="<?= signupValue($values, 'street') ?>">
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="street_additional" placeholder="Address line 2 (optional)" name="street_additional" maxlength="255" value="<?= signupValue($values, 'street_additional') ?>">
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="city" placeholder="City (optional)" name="city" maxlength="255" value="<?= signupValue($values, 'city') ?>">
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="state" placeholder="State (optional)" name="state" maxlength="255" value="<?= signupValue($values, 'state') ?>">
            </div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" id="zip" placeholder="ZIP code (optional)" name="zip" inputmode="numeric" pattern="[0-9]+" value="<?= signupValue($values, 'zip') ?>">
            </div>
            <button type="submit" class="btn btn-primary">Create</button>
          </form>
          <hr />
          <p class="text-center">
              <small>
                <a href="./index.php">Login</a> | <a href="./forgot_pass.php">Forgot Password</a>
              </small>
          </p>
        </div>
      </div>
    </main>
    <?php include_once "./include/footer.php"; ?>
  </body>
</html>
