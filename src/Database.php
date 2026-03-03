<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

final class Database {
    private static ?PDO $pdo = null;

    /** @param array{host:string,name:string,user:string,pass:string} $cfg */
    public static function init(array $cfg): void {
        if (self::$pdo) return;
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $cfg['host'], $cfg['name']);
        try {
            self::$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            // Avoid leaking credentials
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Database connection failed']);
            exit;
        }
    }

    public static function pdo(): PDO {
        if (!self::$pdo) {
            throw new \RuntimeException('Database not initialized');
        }
        return self::$pdo;
    }
}
