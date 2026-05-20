<?php

declare(strict_types=1);

namespace Core\Database;

use PDO;
use PDOException;
use RuntimeException;

final class Connection
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            self::$instance = self::createConnection();
        }

        return self::$instance;
    }

    private static function createConnection(): PDO
    {
        $config = self::getConfig();
        $dsn = self::buildDsn($config);

        try {
            return new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                self::getOptions()
            );
        } catch (PDOException $e) {
            throw new RuntimeException('Database connection failed: ' . $e->getMessage());
        }
    }

    private static function getConfig(): array
    {
        $connection = config('database.default');
        return config("database.connections.{$connection}");
    }

    private static function buildDsn(array $config): string
    {
        return sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );
    }

    private static function getOptions(): array
    {
        return [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
    }

    public static function reconnect(): PDO
    {
        self::disconnect();
        return self::getInstance();
    }

    public static function disconnect(): void
    {
        self::$instance = null;
    }
}
