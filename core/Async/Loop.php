<?php

declare(strict_types=1);

namespace Core\Async;

use React\EventLoop\LoopInterface;

final class Loop
{
    private static ?LoopInterface $loop = null;

    public static function getInstance(): LoopInterface
    {
        if (self::$loop === null) {
            self::$loop = \React\EventLoop\Loop::get();
        }

        return self::$loop;
    }

    public static function setLoop(LoopInterface $loop): void
    {
        self::$loop = $loop;
    }

    public static function run(): void
    {
        self::getInstance()->run();
    }

    public static function stop(): void
    {
        self::getInstance()->stop();
    }

    public static function addTimer(float $interval, callable $callback): void
    {
        self::getInstance()->addTimer($interval, $callback);
    }

    public static function addPeriodicTimer(float $interval, callable $callback): void
    {
        self::getInstance()->addPeriodicTimer($interval, $callback);
    }

    public static function futureTick(callable $callback): void
    {
        self::getInstance()->futureTick($callback);
    }
}
