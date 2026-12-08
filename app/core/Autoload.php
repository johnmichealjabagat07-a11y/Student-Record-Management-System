<?php
declare(strict_types=1);

final class Autoload
{
    public static function register(): void
    {
        spl_autoload_register(static function (string $class): void {
            $locations = [
                Config::APP_ROOT . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'core' . DIRECTORY_SEPARATOR . $class . '.php',
                Config::APP_ROOT . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . $class . '.php',
                Config::APP_ROOT . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . $class . '.php',
            ];

            foreach ($locations as $file) {
                if (is_file($file)) {
                    require_once $file;
                    return;
                }
            }
        });
    }
}
