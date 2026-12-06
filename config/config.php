
<?php

session_start();

// Include required functions
require_once(__DIR__ . '/../functions/activity.php');
require_once(__DIR__ . '/../functions/auth.php');
require_once(__DIR__ . '/../functions/redirect.php');
require_once(__DIR__ . '/../functions/session.php');
require_once(__DIR__ . '/../functions/csrf.php');

// Application URL
define('BASE_URL', 'http://localhost/it3a');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'bulaknimama');
define('DB_USER', 'root');
define('DB_PASS', '');

// Database Connection
try {

    $pdo = new PDO(
        'mysql:host=' . DB_HOST .
        ';dbname=' . DB_NAME .
        ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {

    error_log("Database Connection Error: " . $e->getMessage());

    die("Unable to connect to the database.");

}

?>
