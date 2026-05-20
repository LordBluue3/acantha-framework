<?php

declare(strict_types=1);

namespace App\Jobs;

use Core\Jobs\Job;

/**
 * Example Job
 * 
 * This is an example job showing how to create background tasks.
 * Jobs are useful for time-consuming operations that shouldn't block your bot.
 * 
 * php acantha make:job YourJobName
 */
final class ExampleJob extends Job
{
    protected int $tries = 3;
    protected int $timeout = 60;

    public function __construct(
        private readonly string $message
    ) {
    }

    public function handle(): void
    {
        echo trans('jobs.processing_success') . PHP_EOL;
    }
}
