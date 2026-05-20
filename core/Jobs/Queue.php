<?php

declare(strict_types=1);

namespace Core\Jobs;

final class Queue
{
    private array $jobs = [];
    private array $pending = [];
    private array $processed = [];

    public function push(Job $job): void
    {
        $this->jobs[] = $job;
        $this->pending[] = $job;
    }

    public function process(): void
    {
        while ($job = $this->getNextJob()) {
            $this->executeJob($job);
        }
    }

    public function processOne(): bool
    {
        $job = $this->getNextJob();

        if ($job === null) {
            return false;
        }

        $this->executeJob($job);
        return true;
    }

    private function getNextJob(): ?Job
    {
        return array_shift($this->pending);
    }

    private function executeJob(Job $job): void
    {
        $job->execute();
        $this->markAsProcessed($job);
    }

    private function markAsProcessed(Job $job): void
    {
        $this->processed[] = [
            'job' => $job,
            'failed' => $job->hasFailed(),
            'timestamp' => time(),
        ];
    }

    public function count(): int
    {
        return count($this->jobs);
    }

    public function pending(): int
    {
        return count($this->pending);
    }

    public function processed(): int
    {
        return count($this->processed);
    }

    public function getProcessedJobs(): array
    {
        return $this->processed;
    }

    public function clear(): void
    {
        $this->jobs = [];
        $this->pending = [];
        $this->processed = [];
    }
}
