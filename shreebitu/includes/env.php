<?php
/**
 * ============================================================
 * LIGHTWEIGHT .ENV LOADER
 * ============================================================
 * Purpose: Parses .env file and loads values into $_ENV and
 *          getenv() without requiring Composer or vlucas/phpdotenv.
 *
 * Usage:   loadEnv(__DIR__ . '/../.env');
 *          $value = env('DB_HOST', 'default_value');
 * ============================================================
 */

/**
 * Parse and load a .env file into the environment.
 *
 * @param string $path Absolute path to the .env file
 * @return void
 */
function loadEnv(string $path): void
{
    if (!file_exists($path) || !is_readable($path)) {
        return; // Fail silently — allows fallback to hardcoded defaults
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        // Skip comments
        $line = trim($line);
        if (empty($line) || $line[0] === '#') {
            continue;
        }

        // Split on first '=' only
        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        $value = trim($parts[1]);

        // Remove surrounding quotes if present
        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        // Don't overwrite existing environment variables
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

/**
 * Get an environment variable with a fallback default.
 *
 * @param string $key     The environment variable name
 * @param mixed  $default Fallback value if not set
 * @return mixed
 */
function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);

    if ($value === false || $value === null) {
        return $default;
    }

    // Cast common string booleans
    $lower = strtolower($value);
    if ($lower === 'true') return true;
    if ($lower === 'false') return false;
    if ($lower === 'null') return null;

    return $value;
}
