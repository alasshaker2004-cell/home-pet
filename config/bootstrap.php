<?php
/**
 * Home Pet (HPEMS) - Bootstrap file
 *
 * Loaded at the top of every page. It loads the configuration,
 * registers a simple class loader (no framework) and starts the session.
 */

require_once __DIR__ . '/config.php';

/**
 * Simple class loader: looks for a class file inside the project packages
 * (dataaccess, entity, control). Written from scratch, no Composer needed.
 */
spl_autoload_register(function (string $className): void {
    $packages = ['dataaccess', 'entity', 'control'];
    foreach ($packages as $package) {
        $file = __DIR__ . '/../' . $package . '/' . $className . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

// Start the session once (needed for login state and CSRF tokens).
if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}

/**
 * Escapes a value before printing it in HTML (prevents XSS).
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Returns the CSRF token of the current session (creates it if missing).
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Checks that the submitted CSRF token matches the session token.
 */
function isValidCsrf(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
