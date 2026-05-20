<?php

declare(strict_types=1);

namespace Core\Support;

final class Config
{
    private static array $items = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        $parts = explode('.', $key);
        $file = array_shift($parts);

        if (!isset(self::$items[$file])) {
            self::load($file);
        }

        return self::getValue($file, $parts, $default);
    }

    private static function load(string $file): void
    {
        $path = self::getConfigPath($file);

        if (!file_exists($path)) {
            self::$items[$file] = [];
            return;
        }

        self::$items[$file] = require $path;
    }

    private static function getConfigPath(string $file): string
    {
        return dirname(__DIR__, 2) . "/config/{$file}.php";
    }

    private static function getValue(string $file, array $parts, mixed $default): mixed
    {
        $value = self::$items[$file];

        foreach ($parts as $part) {
            if (!is_array($value) || !isset($value[$part])) {
                return $default;
            }
            $value = $value[$part];
        }

        return $value;
    }

    public static function all(): array
    {
        return self::$items;
    }

    public static function clear(): void
    {
        self::$items = [];
    }
}
