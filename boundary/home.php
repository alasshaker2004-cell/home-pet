<?php
/**
 * Package: Boundary
 * Customer home page (shown after a customer logs in).
 * The product catalog will be added in Increment 1 / 2.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/layout.php';

// Only logged-in customers can open this page.
if (($_SESSION['user_role'] ?? '') !== 'customer') {
    header('Location: ' . BASE_URL . '/boundary/login.php');
    exit;
}

renderHeader('Home');
?>
<section class="card wide">
    <h1>Welcome to Home Pet, <?= e($_SESSION['user_name']) ?>!</h1>
    <p class="subtitle">You are logged in as a <strong>customer</strong>.</p>
    <div class="tiles">
        <div class="tile">🛍️<span>Browse Products</span><small>Next increment</small></div>
        <div class="tile">🛒<span>My Cart</span><small>Next increment</small></div>
        <div class="tile">📦<span>My Orders</span><small>Next increment</small></div>
    </div>
</section>
<?php
renderFooter();
