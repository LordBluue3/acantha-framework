<?php

declare(strict_types=1);

namespace Core\Jobs;

abstract class Job
{
    protected int $tries = 1;
    protected int $timeout = 60;
    protected bool $failed = false;

    abstract public function handle(): void;

    final public function execute(): void
    {
        try {
            $this->handle();
        } catch (\Throwable $e) {
            $this->failed = true;
            $this->onFailure($e);
        }
    }

    protected function onFailure(\Throwable $exception): void
    {
        error_log(sprintf(
            'Job failed: %s - %s',
            static::class,
            $exception->getMessage()
        ));
    }

    final public function getTries(): int
    {
        return $this->tries;
    }

    final public function getTimeout(): int
    {
        return $this->timeout;
    }

    final public function hasFailed(): bool
    {
        return $this->failed;
    }
}
