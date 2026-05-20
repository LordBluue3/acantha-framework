<?php

declare(strict_types=1);

namespace Core\Database;

use PDO;

final class DB
{
    public static function table(string $table): QueryBuilder
    {
        return (new QueryBuilder())->table($table);
    }

    public static function connection(): PDO
    {
        return Connection::getInstance();
    }

    public static function reconnect(): PDO
    {
        return Connection::reconnect();
    }

    public static function disconnect(): void
    {
        Connection::disconnect();
    }
}
