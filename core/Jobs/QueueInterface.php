<?php

declare(strict_types=1);

namespace Core\Jobs;

interface QueueInterface
{
    public function push(Job $job, string $queue = 'default'): int;
    
    public function pop(string $queue = 'default'): ?array;
    
    public function delete(int $id): void;
    
    public function release(int $id, int $delay = 0): void;
    
    public function fail(int $id, string $exception): void;
    
    public function size(string $queue = 'default'): int;
    
    public function unserialize(string $payload): Job;
}
