<?php
/**
 * db.php
 * This file handles the database connection.
 * It creates one PDO connection for all pages.
 */

// Start the session once so forms can use CSRF tokens.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Set database values (change these when your setup is different).
define('DB_HOST', 'localhost');
define('DB_NAME', 'adresboek');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Build the DSN string for PDO.
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

// Set PDO options.
// ERRMODE_EXCEPTION shows real errors when something fails.
// FETCH_ASSOC returns rows as arrays like $row['first_name'].
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Try to connect. If it fails, stop and show the error.
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Log technical details for debugging, but keep user output generic.
    error_log("Database connection failed: " . $e->getMessage());
    die("Er is een technische fout opgetreden. Probeer het later opnieuw.");
}

// Return one CSRF token per session.
function csrf_token()
{
    // Create one token per session and reuse it on forms.
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Validate the posted CSRF token.
function csrf_is_valid($token)
{
    // hash_equals prevents timing attacks during token comparison.
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}