<?php

declare(strict_types=1);

namespace Core\Services;

abstract class Service
{
    private static array $instances = [];

    public static function getInstance(): static
    {
        $class = static::class;

        if (!isset(self::$instances[$class])) {
            self::$instances[$class] = new static();
        }

        return self::$instances[$class];
    }

    public static function make(): static
    {
        return new static();
    }

    protected function __construct()
    {
    }
}
