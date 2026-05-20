<?php

declare(strict_types=1);

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return Core\Support\Env::get($key, $default);
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Core\Support\Config::get($key, $default);
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return Core\Support\Path::base($path);
    }
}

if (!function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return Core\Support\Path::app($path);
    }
}

if (!function_exists('core_path')) {
    function core_path(string $path = ''): string
    {
        return Core\Support\Path::core($path);
    }
}

if (!function_exists('trans')) {
    function trans(string $key, array $replace = []): string
    {
        return Core\Support\Lang::getInstance()->get($key, $replace);
    }
}

if (!function_exists('__')) {
    function __(string $key, array $replace = []): string
    {
        return trans($key, $replace);
    }
}

if (!function_exists('dispatch')) {
    function dispatch(Core\Jobs\Job $job, ?string $queue = null): int
    {
        return Core\Jobs\Dispatcher::dispatch($job, $queue);
    }
}
