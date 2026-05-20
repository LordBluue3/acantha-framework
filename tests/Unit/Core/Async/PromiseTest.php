<?php

declare(strict_types=1);

use Core\Async\Promise;
use Core\Async\Loop;

test('Promise class exists', function () {
    expect(class_exists(Promise::class))->toBeTrue();
});

test('Promise has create method', function () {
    expect(method_exists(Promise::class, 'create'))->toBeTrue();
});

test('Promise has resolve method', function () {
    expect(method_exists(Promise::class, 'resolve'))->toBeTrue();
});

test('Promise has reject method', function () {
    expect(method_exists(Promise::class, 'reject'))->toBeTrue();
});

test('Promise has all method', function () {
    expect(method_exists(Promise::class, 'all'))->toBeTrue();
});

test('Promise has delay method', function () {
    expect(method_exists(Promise::class, 'delay'))->toBeTrue();
});

test('Promise has timeout method', function () {
    expect(method_exists(Promise::class, 'timeout'))->toBeTrue();
});

test('Promise has retry method', function () {
    expect(method_exists(Promise::class, 'retry'))->toBeTrue();
});
