<?php

declare(strict_types=1);

namespace Core\Support;

final class Env
{
    private static array $cache = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        $value = $_ENV[$key] ?? getenv($key);

        if ($value === false) {
            return $default;
        }

        self::$cache[$key] = self::parse($value);

        return self::$cache[$key];
    }

    private static function parse(string $value): mixed
    {
        return match (strtolower($value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'empty', '(empty)' => '',
            'null', '(null)' => null,
            default => $value,
        };
    }

    public static function clear(): void
    {
        self::$cache = [];
    }
}
