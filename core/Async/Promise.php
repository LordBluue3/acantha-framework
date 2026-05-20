<?php

declare(strict_types=1);

namespace Core\Async;

use React\Promise\PromiseInterface;
use React\Promise\Deferred;
use function React\Promise\all;
use function React\Promise\resolve;
use function React\Promise\reject;

final class Promise
{
    public static function create(callable $executor): PromiseInterface
    {
        $deferred = new Deferred();

        try {
            $executor(
                fn($value) => $deferred->resolve($value),
                fn($reason) => $deferred->reject($reason)
            );
        } catch (\Throwable $e) {
            $deferred->reject($e);
        }

        return $deferred->promise();
    }

    public static function resolve(mixed $value): PromiseInterface
    {
        return resolve($value);
    }

    public static function reject(mixed $reason): PromiseInterface
    {
        return reject($reason);
    }

    public static function all(array $promises): PromiseInterface
    {
        return all($promises);
    }

    public static function delay(int $seconds): PromiseInterface
    {
        $deferred = new Deferred();

        Loop::getInstance()->addTimer($seconds, function() use ($deferred) {
            $deferred->resolve(null);
        });

        return $deferred->promise();
    }

    public static function timeout(PromiseInterface $promise, int $seconds): PromiseInterface
    {
        $deferred = new Deferred();
        $resolved = false;

        $promise->then(
            function($value) use ($deferred, &$resolved) {
                if (!$resolved) {
                    $resolved = true;
                    $deferred->resolve($value);
                }
            },
            function($reason) use ($deferred, &$resolved) {
                if (!$resolved) {
                    $resolved = true;
                    $deferred->reject($reason);
                }
            }
        );

        Loop::getInstance()->addTimer($seconds, function() use ($deferred, &$resolved) {
            if (!$resolved) {
                $resolved = true;
                $deferred->reject(new \RuntimeException('Promise timeout'));
            }
        });

        return $deferred->promise();
    }

    public static function retry(callable $factory, int $maxAttempts = 3, int $delaySeconds = 1): PromiseInterface
    {
        $attempt = function($attemptsLeft) use (&$attempt, $factory, $delaySeconds): PromiseInterface {
            return $factory()->then(
                null,
                function($error) use ($attemptsLeft, $attempt, $delaySeconds) {
                    if ($attemptsLeft <= 1) {
                        return reject($error);
                    }

                    return self::delay($delaySeconds)->then(
                        fn() => $attempt($attemptsLeft - 1)
                    );
                }
            );
        };

        return $attempt($maxAttempts);
    }
}
