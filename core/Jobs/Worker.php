<?php

declare(strict_types=1);

namespace Core\Jobs;

final class Worker
{
    private bool $shouldQuit = false;
    private QueueInterface $queue;

    public function __construct(
        private readonly string $queueName = 'default',
        private readonly int $sleep = 3,
        private readonly int $maxTries = 3
    ) {
        $this->queue = $this->resolveQueue();
    }
    
    private function resolveQueue(): QueueInterface
    {
        $connection = env('QUEUE_CONNECTION', 'mysql');
        
        return match ($connection) {
            'file' => new FileQueue(),
            'mysql' => new DatabaseQueue(),
            default => new DatabaseQueue(),
        };
    }

    public function run(): void
    {
        $this->registerSignalHandlers();

        echo "Worker started on queue: {$this->queueName}\n";

        while (!$this->shouldQuit) {
            $this->processNextJob();
        }

        echo "Worker stopped\n";
    }

    private function processNextJob(): void
    {
        $job = $this->queue->pop($this->queueName);

        if ($job === null) {
            $this->sleep();
            return;
        }

        $this->handleJob($job);
    }

    private function handleJob(array $job): void
    {
        try {
            $instance = $this->queue->unserialize($job['payload']);
            
            echo "Processing job ID: {$job['id']}\n";
            
            $instance->execute();

            if ($instance->hasFailed()) {
                $this->handleFailedJob($job);
            } else {
                $this->queue->delete((int) $job['id']);
                echo "Job {$job['id']} completed\n";
            }
        } catch (\Throwable $e) {
            $this->handleException($job, $e);
        }
    }

    private function handleFailedJob(array $job): void
    {
        $attempts = (int) $job['attempts'];

        if ($attempts >= $this->maxTries) {
            $this->queue->fail((int) $job['id'], 'Max tries exceeded');
            echo "Job {$job['id']} failed after {$attempts} attempts\n";
        } else {
            $this->queue->release((int) $job['id'], $this->calculateDelay($attempts));
            echo "Job {$job['id']} released for retry\n";
        }
    }

    private function handleException(array $job, \Throwable $e): void
    {
        $attempts = (int) $job['attempts'];

        echo "Job {$job['id']} threw exception: {$e->getMessage()}\n";

        if ($attempts >= $this->maxTries) {
            $this->queue->fail((int) $job['id'], $e->getMessage());
        } else {
            $this->queue->release((int) $job['id'], $this->calculateDelay($attempts));
        }
    }

    private function calculateDelay(int $attempts): int
    {
        return $attempts * 60;
    }

    private function sleep(): void
    {
        sleep($this->sleep);
    }

    private function registerSignalHandlers(): void
    {
        if (extension_loaded('pcntl')) {
            pcntl_signal(SIGTERM, fn() => $this->shouldQuit = true);
            pcntl_signal(SIGINT, fn() => $this->shouldQuit = true);
        }
    }

    public function stop(): void
    {
        $this->shouldQuit = true;
    }
}
