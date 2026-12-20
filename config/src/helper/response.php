<?php

declare(strict_types=1);

/**
 * Escape HTML output safely to prevent XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirect to a given relative or absolute path and exit.
 */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/**
 * Send a JSON response with an HTTP status code and exit.
 */
function jsonResponse(array $data, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}