<?php
    // Define path constants
    define("APP_PATH", 'https://heyitssteve.site/SGD/aimvc/public');

    /**
     * Load environment variables from a .env file if present.
     */
    function sgd_str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }

    function sgd_str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }

    function sgd_load_env(string $path): void
    {
        $path = realpath($path);
        if ($path === false || !is_readable($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (sgd_str_starts_with(trim($line), '#')) {
                continue;
            }
            if (!sgd_str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if ($key === '') {
                continue;
            }
            putenv(sprintf('%s=%s', $key, $value));
            $_ENV[$key] = $value;
        }
    }

    /**
     * Helper to read environment variables with a default value.
     */
    function sgd_env(string $key, $default = null)
    {
        $value = getenv($key);
        return $value === false ? $default : $value;
    }

    // Attempt to load .env files from common locations
    $envCandidates = [
        dirname(__DIR__, 2) . '/.env', // <project>/aimvc/.env
        dirname(__DIR__, 3) . '/.env', // <project>/.env
        __DIR__ . '/.env'              // fallback inside config directory
    ];
    foreach ($envCandidates as $candidate) {
        sgd_load_env($candidate);
    }

    // Database configuration (can be overridden via .env)
    define("DB_HOST", sgd_env('SGD_DB_HOST', '127.0.0.1'));
    define("DB_NAME", sgd_env('SGD_DB_NAME', 'sgd'));
    define("DB_USER", sgd_env('SGD_DB_USER', 'root'));
    define("DB_PASS", sgd_env('SGD_DB_PASS', 'Steve2025!'));

    // SMTP configuration for OTP emails
    define("SMTP_HOST", sgd_env('SGD_SMTP_HOST', ''));
    define("SMTP_PORT", (int) sgd_env('SGD_SMTP_PORT', 587));
    define("SMTP_USER", sgd_env('SGD_SMTP_USER', ''));
    define("SMTP_PASS", sgd_env('SGD_SMTP_PASS', ''));
    define("SMTP_ENCRYPTION", sgd_env('SGD_SMTP_ENCRYPTION', 'tls')); // tls or ssl
    define("SMTP_FROM_EMAIL", sgd_env('SGD_SMTP_FROM_EMAIL', 'no-reply@sgd.local'));
    define("SMTP_FROM_NAME", sgd_env('SGD_SMTP_FROM_NAME', 'SGD System'));
?>
