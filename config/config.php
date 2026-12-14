<?php
/**
 * Home Pet (HPEMS) - Configuration file
 *
 * Database connection settings. Change these values to match
 * your local XAMPP / MySQL installation.
 */

// The DSN can be overridden by an environment variable (used by the unit tests).
define('DB_DSN', getenv('HP_DB_DSN') ?: 'mysql:host=localhost;dbname=home_pet;charset=utf8mb4');
define('DB_USER', getenv('HP_DB_USER') !== false ? getenv('HP_DB_USER') : 'root');
define('DB_PASSWORD', getenv('HP_DB_PASSWORD') !== false ? getenv('HP_DB_PASSWORD') : '');

// Base URL of the project (folder name inside htdocs).
define('BASE_URL', getenv('HP_BASE_URL') !== false ? getenv('HP_BASE_URL') : '/home-pet');

// Application name shown in the pages.
define('APP_NAME', 'Home Pet');
