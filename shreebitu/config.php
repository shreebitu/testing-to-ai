<?php
/**
 * ============================================================
 * GLOBAL CONFIGURATION FILE
 * ============================================================
 * Purpose: Defines base URLs, debug mode, and global constants
 *          used across the entire application.
 * Used by: Every page via includes/init.php
 * ============================================================
 */

// Base URL of the project (change to '/' if deployed at domain root)
// This is prepended to all internal links and asset paths
$base_url = '/shreebitu/';

// Assets URL — points to the /assets/ folder for CSS, JS, images
$assets_url = $base_url . 'assets/';

// Debug Mode — controls whether PHP errors are shown
// IMPORTANT: Set to false in production to hide error details from users
define('DEBUG_MODE', true);

// Enable or disable error reporting based on debug mode
if (DEBUG_MODE) {
    // Show all errors during development
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    // Hide all errors in production (errors still logged to server log)
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Database constants (Optional — currently using variables in db.php)
// Uncomment and use these if you prefer constants over variables:
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'shreebitu_playstore');
// define('DB_USER', 'root');
// define('DB_PASS', '');
