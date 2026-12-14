<?php
/**
 * Package: Boundary
 * Shared page layout (header and footer) used by all pages.
 */

function renderHeader(string $title): void
{
    $loggedIn = isset($_SESSION['user_id']);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e(BASE_URL) ?>/index.php">🐾 <?= e(APP_NAME) ?></a>
    <nav>
        <?php if ($loggedIn): ?>
            <span class="hello">Hello, <?= e($_SESSION['user_name']) ?></span>
            <a href="<?= e(BASE_URL) ?>/boundary/logout.php">Logout</a>
        <?php else: ?>
            <a href="<?= e(BASE_URL) ?>/boundary/login.php">Login</a>
            <a href="<?= e(BASE_URL) ?>/boundary/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php
}

function renderFooter(): void
{
    ?>
</main>
<footer class="footer">&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> – Pet Supplies Store</footer>
</body>
</html>
    <?php
}
