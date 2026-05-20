<?php

declare(strict_types=1);

use Core\Console\Application;

test('Application can be instantiated', function () {
    $app = new Application(['acantha']);
    
    expect($app)->toBeInstanceOf(Application::class);
});

test('Application returns error code for no command', function () {
    $app = new Application(['acantha']);
    
    $result = $app->run();
    
    expect($result)->toBe(1);
});

test('Application returns success for list command', function () {
    $app = new Application(['acantha', 'list']);
    
    $result = $app->run();
    
    expect($result)->toBe(0);
});

test('Application returns error for unknown command', function () {
    $app = new Application(['acantha', 'unknown-command']);
    
    $result = $app->run();
    
    expect($result)->toBe(1);
});

test('Application returns error for make command without name', function () {
    $app = new Application(['acantha', 'make:command']);
    
    $result = $app->run();
    
    expect($result)->toBe(1);
});

