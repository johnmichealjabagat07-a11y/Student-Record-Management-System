<?php
declare(strict_types=1);

final class Config
{
    public const APP_ROOT = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..';

    public static function database(): array
    {
        return [
            'host' => getenv('SRMS_DB_HOST') ?: 'localhost',
            'name' => getenv('SRMS_DB_NAME') ?: 'school_db',
            'user' => getenv('SRMS_DB_USER') ?: 'root',
            'password' => getenv('SRMS_DB_PASSWORD') ?: '',
            'port' => self::databasePort(),
            'charset' => 'utf8mb4',
        ];
    }

    private static function databasePort(): int
    {
        $port = getenv('SRMS_DB_PORT');
        $port = $port === false || $port === '' ? '3307' : $port;

        if (!ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) {
            throw new InvalidArgumentException('SRMS_DB_PORT must be a valid TCP port number.');
        }

        return (int) $port;
    }

    public static function baseUrl(): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $directory = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        return ($directory === '' || $directory === '.') ? '/' : $directory . '/';
    }

    public static function basePath(): string
    {
        $urlPath = parse_url(self::baseUrl(), PHP_URL_PATH);

        return rtrim(is_string($urlPath) ? rawurldecode($urlPath) : '', '/');
    }
}
