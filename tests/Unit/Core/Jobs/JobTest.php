<?php

declare(strict_types=1);

use Core\Jobs\Job;

class TestJob extends Job
{
    public bool $handled = false;
    
    public function __construct(
        private string $data = 'test'
    ) {
    }
    
    public function handle(): void
    {
        $this->handled = true;
    }
    
    public function getData(): string
    {
        return $this->data;
    }
}

test('job can be instantiated', function () {
    $job = new TestJob('test data');
    
    expect($job)->toBeInstanceOf(Job::class);
    expect($job->getData())->toBe('test data');
});

test('execute calls handle method', function () {
    $job = new TestJob();
    
    $job->execute();
    
    expect($job->handled)->toBeTrue();
});

test('getTries returns default tries', function () {
    $job = new TestJob();
    
    expect($job->getTries())->toBe(1);
});

test('getTimeout returns default timeout', function () {
    $job = new TestJob();
    
    expect($job->getTimeout())->toBe(60);
});

test('onFailure can be called', function () {
    $job = new TestJob();
    $exception = new Exception('Test error');
    
    expect(fn() => $job->onFailure($exception))->not->toThrow(Exception::class);
});

