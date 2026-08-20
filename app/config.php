<?php
/**
 * Loads environment values without an external dependency. Keep .env above
 * public/ and never expose it through the web server.
 */
$envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
$environment = [];

if (is_readable($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $environment[trim($key)] = trim($value, " \t\n\r\0\x0B\\\"'");
    }
}

function env_value(string $key, string $default = ''): string
{
    global $environment;
    return $environment[$key] ?? $default;
}

define('APP_ENV', env_value('APP_ENV', 'production'));
define('APP_SECRET', env_value('APP_SECRET'));
define('DB_HOST', env_value('DB_HOST'));
define('DB_NAME', env_value('DB_NAME'));
define('DB_USER', env_value('DB_USER'));
define('DB_PASS', env_value('DB_PASS'));

// Use secure cookies only when the request is actually served over HTTPS.
if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $isHttps,
        'path' => '/',
    ]);
    session_start();
}
