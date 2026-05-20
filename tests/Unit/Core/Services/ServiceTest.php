<?php

declare(strict_types=1);

use Core\Services\Service;

class TestService extends Service
{
    private int $counter = 0;
    
    public function increment(): int
    {
        return ++$this->counter;
    }
    
    public function getCounter(): int
    {
        return $this->counter;
    }
}

test('getInstance returns same instance', function () {
    $instance1 = TestService::getInstance();
    $instance2 = TestService::getInstance();
    
    expect($instance1)->toBe($instance2);
});

test('singleton maintains state', function () {
    $service = TestService::getInstance();
    
    $service->increment();
    $service->increment();
    
    expect($service->getCounter())->toBe(2);
});

test('make creates new instance each time', function () {
    $instance1 = TestService::make();
    $instance2 = TestService::make();
    
    expect($instance1)->not->toBe($instance2);
});

test('getInstance and make return different instances', function () {
    $singleton = TestService::getInstance();
    $new = TestService::make();
    
    expect($singleton)->not->toBe($new);
});

