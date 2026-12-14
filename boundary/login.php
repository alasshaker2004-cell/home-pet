<?php
/**
 * Package: Boundary
 * Class:   LoginPage  (file: boundary/login.php)
 *
 * Shows the login form for customers and the administrator and
 * redirects each one to the right page after a successful login.
 * Use case 2: Login.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/layout.php';

class LoginPage
{
    private string $errorMessage = '';
    private string $oldEmail = '';
    private AuthManager $authManager;

    public function __construct()
    {
        $this->authManager = new AuthManager();
    }

    public function handleRequest(): void
    {
        // A logged-in user does not need to see the login form.
        if (isset($_SESSION['user_role'])) {
            $this->redirect($_SESSION['user_role']);
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->submit($_POST['email'] ?? '', $_POST['password'] ?? '', $_POST['csrf_token'] ?? null);
        }
        $this->display();
    }

    /**
     * Sends the email and password to AuthManager.
     */
    public function submit(string $email, string $password, ?string $csrf): void
    {
        $this->oldEmail = $email;

        if (!isValidCsrf($csrf)) {
            $this->showError('Your session has expired. Please try again.');
            return;
        }
        if (trim($email) === '' || $password === '') {
            $this->showError('Please fill in all fields.');        // Alternative flow 1
            return;
        }

        $user = $this->authManager->login($email, $password);
        if ($user === null) {
            $this->showError('Invalid email or password.');       // Alternative flow 2
            return;
        }
        $this->redirect($user->getRole());                         // Step 7
    }

    public function showError(string $message): void
    {
        $this->errorMessage = $message;
    }

    /**
     * Sends the customer to the home page and the admin to the dashboard.
     */
    public function redirect(string $role): void
    {
        $target = $role === 'admin' ? '/admin/dashboard.php' : '/boundary/home.php';
        header('Location: ' . BASE_URL . $target);
        exit;
    }

    public function display(): void
    {
        $success = $_SESSION['flash_success'] ?? '';
        unset($_SESSION['flash_success']);
        renderHeader('Login');
        ?>
        <section class="card narrow">
            <h1>Welcome Back</h1>
            <p class="subtitle">Login to your Home Pet account.</p>
            <?php if ($success !== ''): ?>
                <div class="alert success"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($this->errorMessage !== ''): ?>
                <div class="alert error"><?= e($this->errorMessage) ?></div>
            <?php endif; ?>

            <form method="post" action="" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= e($this->oldEmail) ?>" placeholder="name@example.com">
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Your password">
                </div>
                <button type="submit" class="btn">Login</button>
            </form>
            <p class="switch">New customer? <a href="register.php">Create an account</a></p>
        </section>
        <?php
        renderFooter();
    }
}

// Run the page
(new LoginPage())->handleRequest();
