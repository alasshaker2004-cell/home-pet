<?php
/**
 * Package: Boundary
 * Logs the user out and returns to the login page.
 */
require_once __DIR__ . '/../config/bootstrap.php';

(new AuthManager())->logout();
header('Location: ' . BASE_URL . '/boundary/login.php');
exit;
