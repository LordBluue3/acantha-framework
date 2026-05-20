<?php

declare(strict_types=1);

use Core\Support\Path;

test('base returns base path', function () {
    $path = Path::base();
    
    expect($path)->toBeString();
    expect($path)->not->toBeEmpty();
});

test('base returns base path with suffix', function () {
    $path = Path::base('test/file.php');
    
    expect($path)->toContain('test/file.php');
});

test('app returns app path', function () {
    $path = Path::app();
    
    expect($path)->toContain('app');
});

test('core returns core path', function () {
    $path = Path::core();
    
    expect($path)->toContain('core');
});

test('config returns config path', function () {
    $path = Path::config();
    
    expect($path)->toContain('config');
});

test('storage returns storage path', function () {
    $path = Path::storage();
    
    expect($path)->toContain('storage');
});

test('paths include suffix when provided', function () {
    expect(Path::app('Commands'))->toContain('app/Commands');
    expect(Path::core('Support'))->toContain('core/Support');
    expect(Path::config('app.php'))->toContain('config/app.php');
});



