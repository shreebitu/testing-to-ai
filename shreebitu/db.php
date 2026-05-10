<?php
/**
 * ============================================================
 * DATABASE CONNECTION FILE
 * ============================================================
 * Purpose: Establishes a secure PDO connection to the MySQL database.
 * Used by: Every page via includes/init.php
 * Output:  $pdo — a PDO database connection object
 *
 * Security: Credentials loaded from .env file (never hardcoded).
 *           Error messages sanitized to prevent info leakage.
 * ============================================================
 */

// Load environment variables from .env file
require_once __DIR__ . '/includes/env.php';
loadEnv(__DIR__ . '/.env');

// Database credentials from environment (with safe defaults for local dev)
$host   = env('DB_HOST', '127.0.0.1');
$port   = env('DB_PORT', '3306');
$dbname = env('DB_NAME', 'shreebitu_playstore');
$user   = env('DB_USER', 'root');
$pass   = env('DB_PASS', '');

// Application mode
$app_debug = env('APP_DEBUG', false);

try {
    // Create PDO connection with UTF-8 support for special characters
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // Use real prepared statements
        ]
    );
} catch (PDOException $e) {
    // SECURITY: Never expose raw PDO error messages to end users
    if ($app_debug) {
        die("Database connection failed: " . $e->getMessage());
    } else {
        // Log the real error server-side
        error_log("MODFIRE DB Error: " . $e->getMessage());
        die("A database error occurred. Please try again later or contact the administrator.");
    }
}
?>