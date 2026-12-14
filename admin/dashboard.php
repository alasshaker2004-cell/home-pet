<?php
/**
 * Package: Boundary
 * Admin dashboard (shown after the administrator logs in).
 * Management pages will be added in the next increments.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../boundary/layout.php';

// Only the admin can open this page (role-based access control).
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ' . BASE_URL . '/boundary/login.php');
    exit;
}

renderHeader('Admin Dashboard');
?>
<section class="card wide">
    <h1>Admin Dashboard</h1>
    <p class="subtitle">Logged in as <strong><?= e($_SESSION['user_name']) ?></strong> (administrator).</p>
    <div class="tiles">
        <div class="tile">🏷️<span>Products &amp; Inventory</span><small>Next increment</small></div>
        <div class="tile">📋<span>Orders</span><small>Next increment</small></div>
        <div class="tile">💳<span>Payments</span><small>Next increment</small></div>
        <div class="tile">📊<span>Reports</span><small>Next increment</small></div>
    </div>
</section>
<?php
renderFooter();
