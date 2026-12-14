<?php
/**
 * Home Pet (HPEMS) - entry point.
 * Sends the visitor to the right page depending on the login state.
 */
require_once __DIR__ . '/config/bootstrap.php';

$role = $_SESSION['user_role'] ?? null;
if ($role === 'admin') {
    $target = '/admin/dashboard.php';
} elseif ($role === 'customer') {
    $target = '/boundary/home.php';
} else {
    $target = '/boundary/login.php';
}
header('Location: ' . BASE_URL . $target);
exit;
