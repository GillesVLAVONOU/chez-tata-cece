<?php
declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $config = require APP_PATH . '/config.php';
        $host = $config['db_host'];
        $database = $config['db_name'];
        $user = $config['db_user'];
        $password = $config['db_pass'];
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};dbname={$database};charset={$charset}";

        self::$pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return self::$pdo;
    }
}
