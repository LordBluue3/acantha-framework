<?php

declare(strict_types=1);

namespace Core\Support;

final class Path
{
    public static function base(string $path = ''): string
    {
        return dirname(__DIR__, 2) . '/' . ltrim($path, '/');
    }

    public static function app(string $path = ''): string
    {
        return self::base('app/' . ltrim($path, '/'));
    }

    public static function core(string $path = ''): string
    {
        return self::base('core/' . ltrim($path, '/'));
    }

    public static function config(string $path = ''): string
    {
        return self::base('config/' . ltrim($path, '/'));
    }

    public static function storage(string $path = ''): string
    {
        return self::base('storage/' . ltrim($path, '/'));
    }
}
