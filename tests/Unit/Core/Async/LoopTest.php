<?php

declare(strict_types=1);

use Core\Async\Loop;

test('Loop class exists', function () {
    expect(class_exists(Loop::class))->toBeTrue();
});

test('Loop has getInstance method', function () {
    expect(method_exists(Loop::class, 'getInstance'))->toBeTrue();
});

test('Loop has run method', function () {
    expect(method_exists(Loop::class, 'run'))->toBeTrue();
});

test('Loop has stop method', function () {
    expect(method_exists(Loop::class, 'stop'))->toBeTrue();
});

test('Loop has addTimer method', function () {
    expect(method_exists(Loop::class, 'addTimer'))->toBeTrue();
});

test('Loop has addPeriodicTimer method', function () {
    expect(method_exists(Loop::class, 'addPeriodicTimer'))->toBeTrue();
});

test('Loop has futureTick method', function () {
    expect(method_exists(Loop::class, 'futureTick'))->toBeTrue();
});

test('Loop getInstance returns singleton', function () {
    $loop1 = Loop::getInstance();
    $loop2 = Loop::getInstance();
    
    expect($loop1)->toBe($loop2);
});
