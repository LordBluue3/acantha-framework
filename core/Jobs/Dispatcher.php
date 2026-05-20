<?php

declare(strict_types=1);

namespace Core\Jobs;

final class Dispatcher
{
    private static ?QueueInterface $queue = null;
    private static string $defaultQueue = 'default';

    public static function dispatch(Job $job, ?string $queue = null): int
    {
        $queueName = $queue ?? self::$defaultQueue;
        return self::getQueue()->push($job, $queueName);
    }

    public static function getQueue(): QueueInterface
    {
        if (self::$queue === null) {
            self::$queue = self::resolveQueue();
        }

        return self::$queue;
    }
    
    private static function resolveQueue(): QueueInterface
    {
        $connection = env('QUEUE_CONNECTION', 'mysql');
        
        return match ($connection) {
            'file' => new FileQueue(),
            'mysql' => new DatabaseQueue(),
            default => new DatabaseQueue(),
        };
    }

    public static function size(?string $queue = null): int
    {
        $queueName = $queue ?? self::$defaultQueue;
        return self::getQueue()->size($queueName);
    }

    public static function setDefaultQueue(string $queue): void
    {
        self::$defaultQueue = $queue;
    }
}
