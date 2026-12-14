<?php
/**
 * Package: Boundary
 * Class:   RegisterPage  (file: boundary/register.php)
 *
 * Shows the registration form, sends the data to AuthManager
 * and displays validation errors or a success message.
 * Use case 1: Register.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/layout.php';

class RegisterPage
{
    /** @var array<string,string> Validation errors (field => message). */
    private array $errors = [];

    /** @var array<string,string> Values typed by the user (kept after errors). */
    private array $oldInput = [];

    private AuthManager $authManager;

    public function __construct()
    {
        $this->authManager = new AuthManager();
    }

    /**
     * Entry point: decides whether to show the form or handle a submission.
     */
    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->submit($_POST);
        }
        $this->display();
    }

    /**
     * Sends the submitted data to the control class (AuthManager).
     */
    public function submit(array $post): void
    {
        $this->oldInput = [
            'full_name' => $post['full_name'] ?? '',
            'email'     => $post['email'] ?? '',
            'phone'     => $post['phone'] ?? '',
            'address'   => $post['address'] ?? '',
        ];

        if (!isValidCsrf($post['csrf_token'] ?? null)) {
            $this->showErrors(['form' => 'Your session has expired. Please try again.']);
            return;
        }

        $result = $this->authManager->register([
            'full_name'        => $post['full_name'] ?? '',
            'email'            => $post['email'] ?? '',
            'phone'            => $post['phone'] ?? '',
            'address'          => $post['address'] ?? '',
            'password'         => $post['password'] ?? '',
            'confirm_password' => $post['confirm_password'] ?? '',
        ]);

        if ($result['success']) {
            $this->showSuccess('Account created successfully. You can now log in.');
        } else {
            $this->showErrors($result['errors']);
        }
    }

    public function showErrors(array $errors): void
    {
        $this->errors = $errors;
    }

    /**
     * Saves the message in the session and redirects to the login page.
     */
    public function showSuccess(string $message): void
    {
        $_SESSION['flash_success'] = $message;
        header('Location: ' . BASE_URL . '/boundary/login.php');
        exit;
    }

    /**
     * Prints the registration form.
     */
    public function display(): void
    {
        renderHeader('Create Account');
        ?>
        <section class="card">
            <h1>Create a New Account</h1>
            <p class="subtitle">Register to order pet supplies online.</p>
            <?php if (isset($this->errors['form'])): ?>
                <div class="alert error"><?= e($this->errors['form']) ?></div>
            <?php elseif (!empty($this->errors)): ?>
                <div class="alert error">Please correct the errors below.</div>
            <?php endif; ?>

            <form method="post" action="" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <?php
                $this->field('full_name', 'Full Name', 'text', 'e.g. Ahmad Ali');
                $this->field('email', 'Email', 'email', 'name@example.com');
                $this->field('phone', 'Phone Number', 'tel', '0599123456');
                $this->field('address', 'Address', 'text', 'City - Street');
                $this->field('password', 'Password', 'password', 'At least 8 characters');
                $this->field('confirm_password', 'Confirm Password', 'password', 'Repeat the password');
                ?>
                <button type="submit" class="btn">Register</button>
            </form>
            <p class="switch">Already have an account? <a href="login.php">Login</a></p>
        </section>
        <?php
        renderFooter();
    }

    /**
     * Prints one form field with its error message (if any).
     */
    private function field(string $name, string $label, string $type, string $placeholder): void
    {
        $value = $type === 'password' ? '' : ($this->oldInput[$name] ?? '');
        $hasError = isset($this->errors[$name]);
        ?>
        <div class="field<?= $hasError ? ' has-error' : '' ?>">
            <label for="<?= e($name) ?>"><?= e($label) ?></label>
            <input id="<?= e($name) ?>" name="<?= e($name) ?>" type="<?= e($type) ?>"
                   value="<?= e($value) ?>" placeholder="<?= e($placeholder) ?>">
            <?php if ($hasError): ?>
                <small class="error-text"><?= e($this->errors[$name]) ?></small>
            <?php endif; ?>
        </div>
        <?php
    }
}

// Run the page
(new RegisterPage())->handleRequest();
