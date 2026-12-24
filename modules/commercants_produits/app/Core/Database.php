<?php
namespace App\Core;

use PDO;
use PDOException;

/** Singleton PDO */
class Database
{
    private static ?PDO $pdo = null;

    public static function config(): array
    {
        static $cfg = null;
        return $cfg ??= require __DIR__ . '/../../config/config.php';
    }

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $c = self::config()['db'];
            $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset={$c['charset']}";
            try {
                self::$pdo = new PDO($dsn, $c['user'], $c['pass'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => true,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Database connection error.');
            }
            // Crée les tables du module si elles n'existent pas encore (aucun import SQL manuel)
            Installer::ensure(self::$pdo);
        }
        return self::$pdo;
    }
}
