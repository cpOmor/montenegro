<?php
/**
 * Montenegro E-Visa Verification Portal - Configuration
 */

if (!defined('MONTENEGRO_VERIFY_INIT')) {
    define('MONTENEGRO_VERIFY_INIT', true);
}

function montenegro_verify_env(string $key, string $default = ''): string
{
    static $env = null;
    if ($env === null) {
        $env = [];
        $envFile = __DIR__ . '/.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (is_array($lines)) {
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#')) {
                        continue;
                    }
                    if (str_contains($line, '=')) {
                        list($name, $value) = explode('=', $line, 2);
                        $name = trim($name);
                        $value = trim($value, " \t\n\r\0\x0B\"'");
                        $env[$name] = $value;
                    }
                }
            }
        }
    }
    return $env[$key] ?? getenv($key) ?: $default;
}

function montenegro_verify_db_host(): string
{
    return montenegro_verify_env('MONTENEGRO_MYSQL_HOST', '127.0.0.1');
}

function montenegro_verify_db_port(): string
{
    return montenegro_verify_env('MONTENEGRO_MYSQL_PORT', '3306');
}

function montenegro_verify_db_name(): string
{
    return montenegro_verify_env('MONTENEGRO_MYSQL_DB', 'visaguro_e_visa');
}

function montenegro_verify_db_user(): string
{
    return montenegro_verify_env('MONTENEGRO_MYSQL_USER', 'root');
}

function montenegro_verify_db_pass(): string
{
    return montenegro_verify_env('MONTENEGRO_MYSQL_PASS', '');
}

function montenegro_verify_db_table(): string
{
    return montenegro_verify_env('MONTENEGRO_MYSQL_TABLE', 'montenegro_visas');
}
