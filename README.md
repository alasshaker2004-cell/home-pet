# Home Pet (HPEMS)

**Home Pet** is a web-based e-commerce and store management system for a pet supplies store.
This repository contains the implementation of the first two use cases of the system:

1. **Register** – a new customer creates an account.
2. **Login** – customers and the store administrator log in (role-based redirect).

The code is written in **plain PHP 8 without any framework**, following the
**Boundary – Control – Entity (BCE)** design described in the project document.

## Project structure

```
home-pet/
├── index.php                 Entry point (redirects by login state)
├── config/
│   ├── config.php            Database settings
│   └── bootstrap.php         Class loader, session, helper functions
├── boundary/                 «boundary» classes (web pages)
│   ├── register.php          RegisterPage
│   ├── login.php             LoginPage
│   ├── home.php              Customer home page
│   ├── logout.php
│   └── layout.php            Shared header / footer
├── admin/dashboard.php       Admin dashboard
├── control/AuthManager.php   «control» class
├── entity/User.php           «entity» class
├── dataaccess/Database.php   PDO connection (Singleton)
├── assets/css/style.css
├── database/home_pet.sql     MySQL database script
└── tests/run_tests.php       Unit tests (15 test cases)
```

## How to run (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL**.
2. Copy the `home-pet` folder into `C:\xampp\htdocs\`.
3. Open **phpMyAdmin** → *Import* → choose `database/home_pet.sql` → *Go*.
4. Open <http://localhost/home-pet> in the browser.

If your MySQL user or password is different, change them in `config/config.php`.

### Default admin account

| Email | Password |
|-------|----------|
| admin@homepet.com | Admin@123 |

## Run the unit tests

```
cd C:\xampp\htdocs\home-pet
C:\xampp\php\php.exe tests\run_tests.php
```

The tests use an in-memory SQLite database, so they do not change your MySQL data.

## Security features

- Passwords are hashed with `password_hash()` (bcrypt).
- All SQL queries use PDO prepared statements (no SQL injection).
- All output is escaped with `htmlspecialchars()` (no XSS).
- Forms are protected with a CSRF token.
- The session id is regenerated after login, and admin pages check the user role.

## Author

Alaa Shaker Salman – 220220953
Software Engineering (CSCI 2313) / Web and Multimedia Engineering (WDMM 3314) – Islamic University of Gaza
