<?php

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));

/**
 * Load key=value pairs from a .env file into $_ENV without external packages.
 */
function loadEnv(string $filePath): void
{
    if (!is_file($filePath)) {
        return;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $trimmed, 2);
        $key = trim($key);
        $value = trim($value);
        $value = trim($value, "\"'");

        if ($key !== '' && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

loadEnv(ROOT_PATH . '/.env');

define('APP_NAME', $_ENV['APP_NAME'] ?? 'User Task Tracker');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');
define('APP_TIMEZONE', $_ENV['APP_TIMEZONE'] ?? 'UTC');

date_default_timezone_set(APP_TIMEZONE);
