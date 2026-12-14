<?php
/**
 * Package: Control
 * Class:   AuthManager
 *
 * Contains the business logic of the "Register" and "Login" use cases:
 * input validation, password hashing, login checking and sessions.
 */
class AuthManager
{
    /** Minimum allowed password length. */
    private const MIN_PASSWORD_LENGTH = 8;

    /**
     * Use case 1: Register a new customer.
     *
     * @param array $data Keys: full_name, email, phone, address, password, confirm_password
     * @return array ['success' => bool, 'errors' => array<string,string>]
     */
    public function register(array $data): array
    {
        // Step 4: validate the input
        $errors = $this->validateInput($data);

        // Step 5: make sure the email is not already registered
        if (!isset($errors['email']) && User::findByEmail($data['email']) !== null) {
            $errors['email'] = 'This email is already registered.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors]; // Alternative flows 1 and 2
        }

        // Step 6: hash the password and save the new customer
        $user = new User(
            trim($data['full_name']),
            trim($data['email']),
            trim($data['phone']),
            trim($data['address']),
            $this->hashPassword($data['password']),
            'customer'
        );
        $user->save();

        return ['success' => true, 'errors' => []];
    }

    /**
     * Use case 2: Login for customers and the admin.
     *
     * @return User|null The logged-in user, or null if the login failed.
     */
    public function login(string $email, string $password): ?User
    {
        if (trim($email) === '' || $password === '') {
            return null;
        }

        $user = User::findByEmail($email);

        // Same result for "wrong email" and "wrong password" (does not reveal which one).
        if ($user === null || !$this->verifyPassword($password, $user->getPasswordHash())) {
            return null;
        }

        $this->startSession($user);
        return $user;
    }

    /**
     * Ends the current session (logout).
     */
    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    /**
     * Checks all registration fields and returns an array of error messages
     * (field name => message). An empty array means the input is valid.
     */
    private function validateInput(array $data): array
    {
        $errors = [];
        $name = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');
        $password = $data['password'] ?? '';
        $confirm = $data['confirm_password'] ?? '';

        if ($name === '') {
            $errors['full_name'] = 'Full name is required.';
        } elseif (!preg_match('/^[\p{L} ]{3,100}$/u', $name)) {
            $errors['full_name'] = 'Full name must contain letters only (3 to 100 characters).';
        }

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($phone === '') {
            $errors['phone'] = 'Phone number is required.';
        } elseif (!preg_match('/^0\d{9}$/', $phone)) {
            $errors['phone'] = 'Phone number must be 10 digits and start with 0.';
        }

        if ($address === '') {
            $errors['address'] = 'Address is required.';
        } elseif (mb_strlen($address) < 5) {
            $errors['address'] = 'Address must be at least 5 characters.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < self::MIN_PASSWORD_LENGTH
            || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            $errors['password'] = 'Password must be at least 8 characters and contain letters and numbers.';
        }

        if ($password !== $confirm) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        return $errors;
    }

    /**
     * Hashes a password using bcrypt (PHP built-in password_hash).
     */
    private function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Compares a plain password with the stored hash.
     */
    private function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Saves the logged-in user in the session.
     */
    private function startSession(User $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true); // prevents session fixation
        }
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_name'] = $user->getFullName();
        $_SESSION['user_role'] = $user->getRole();
    }
}
