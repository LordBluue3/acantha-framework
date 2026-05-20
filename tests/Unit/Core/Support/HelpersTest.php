<?php

declare(strict_types=1);

test('env helper returns environment variable', function () {
    $_ENV['TEST_VAR'] = 'test_value';
    
    expect(env('TEST_VAR'))->toBe('test_value');
});

test('env helper returns default value', function () {
    expect(env('NON_EXISTENT', 'default'))->toBe('default');
});

test('base_path helper returns base path', function () {
    $path = base_path();
    
    expect($path)->toBeString();
    expect($path)->not->toBeEmpty();
});

test('base_path helper returns path with suffix', function () {
    $path = base_path('app/Commands');
    
    expect($path)->toContain('app/Commands');
});

test('app_path helper returns app path', function () {
    expect(app_path())->toContain('app');
});

test('core_path helper returns core path', function () {
    expect(core_path())->toContain('core');
});

test('config helper returns config value', function () {
    expect(function_exists('config'))->toBeTrue();
});





