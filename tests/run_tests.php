<?php
/**
 * Home Pet (HPEMS) - Unit tests for the Register and Login use cases.
 *
 * Written from scratch (no testing framework). The tests use an in-memory
 * SQLite database, so they do not change the real MySQL data.
 *
 * Run from the project folder:   php tests/run_tests.php
 */
putenv('HP_DB_DSN=sqlite::memory:');
putenv('HP_DB_USER=');
putenv('HP_DB_PASSWORD=');
require_once __DIR__ . '/../config/bootstrap.php';

// Same table as database/home_pet.sql (SQLite syntax).
Database::getInstance()->getConnection()->exec(
    "CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        full_name TEXT NOT NULL, email TEXT NOT NULL UNIQUE, phone TEXT NOT NULL,
        address TEXT NOT NULL, password_hash TEXT NOT NULL,
        role TEXT NOT NULL DEFAULT 'customer', created_at TEXT DEFAULT CURRENT_TIMESTAMP)"
);

$passed = 0;
$failed = 0;

/** Prints the result of one test case. */
function check(string $id, string $title, bool $condition): void
{
    global $passed, $failed;
    $condition ? $passed++ : $failed++;
    printf("%-7s %-62s %s\n", $id, $title, $condition ? 'PASS' : 'FAIL');
}

$auth = new AuthManager();
$valid = [
    'full_name' => 'Ahmad Ali', 'email' => 'ahmad@mail.com', 'phone' => '0599123456',
    'address' => 'Gaza - Rimal', 'password' => 'Pass1234', 'confirm_password' => 'Pass1234',
];

echo "Home Pet - Unit Tests (AuthManager, User)\n";
echo str_repeat('-', 76) . "\n";

// ---------- Register ----------
$r = $auth->register($valid);
check('UT-01', 'Register with valid data succeeds', $r['success'] === true);

$u = User::findByEmail('ahmad@mail.com');
check('UT-02', 'New user is saved with role "customer"', $u !== null && $u->getRole() === 'customer');
check('UT-03', 'Password is stored as a hash, not plain text',
      $u !== null && $u->getPasswordHash() !== 'Pass1234' && password_verify('Pass1234', $u->getPasswordHash()));

$r = $auth->register($valid);
check('UT-04', 'Register with an existing email is rejected',
      !$r['success'] && isset($r['errors']['email']));

$r = $auth->register(array_merge($valid, ['email' => 'new@mail.com', 'full_name' => '']));
check('UT-05', 'Register with empty full name is rejected', isset($r['errors']['full_name']));

$r = $auth->register(array_merge($valid, ['email' => 'ahmad@mail']));
check('UT-06', 'Register with invalid email format is rejected', isset($r['errors']['email']));

$r = $auth->register(array_merge($valid, ['email' => 'p@mail.com', 'phone' => '12345']));
check('UT-07', 'Register with invalid phone number is rejected', isset($r['errors']['phone']));

$r = $auth->register(array_merge($valid, ['email' => 'w@mail.com', 'password' => 'abc', 'confirm_password' => 'abc']));
check('UT-08', 'Register with weak password (< 8 chars) is rejected', isset($r['errors']['password']));

$r = $auth->register(array_merge($valid, ['email' => 'm@mail.com', 'confirm_password' => 'Other123']));
check('UT-09', 'Register with mismatched passwords is rejected', isset($r['errors']['confirm_password']));

// ---------- Login ----------
$user = $auth->login('ahmad@mail.com', 'Pass1234');
check('UT-10', 'Login with correct email and password succeeds', $user !== null);
check('UT-11', 'Session stores the user id and role after login',
      ($_SESSION['user_id'] ?? null) === $user?->getId() && ($_SESSION['user_role'] ?? '') === 'customer');
check('UT-12', 'Login with wrong password fails', $auth->login('ahmad@mail.com', 'Wrong123') === null);
check('UT-13', 'Login with unregistered email fails', $auth->login('nobody@mail.com', 'Pass1234') === null);
check('UT-14', 'Login with empty fields fails', $auth->login('', '') === null);
check('UT-15', 'Login email is not case-sensitive', $auth->login('AHMAD@MAIL.COM', 'Pass1234') !== null);

echo str_repeat('-', 76) . "\n";
printf("Total: %d   Passed: %d   Failed: %d\n", $passed + $failed, $passed, $failed);
exit($failed === 0 ? 0 : 1);
