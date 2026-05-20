<?php

declare(strict_types=1);

use Core\Support\Env;

beforeEach(function () {
    $_ENV = [];
    $_SERVER = [];
    Env::clear();
});

test('get returns environment variable from $_ENV', function () {
    $_ENV['TEST_KEY'] = 'test_value';
    
    expect(Env::get('TEST_KEY'))->toBe('test_value');
});

test('get returns default value when key not found', function () {
    expect(Env::get('NON_EXISTENT', 'default'))->toBe('default');
});

test('get returns null when key not found and no default', function () {
    expect(Env::get('NON_EXISTENT'))->toBeNull();
});

test('get parses boolean true values', function () {
    $_ENV['TRUE_VAL'] = 'true';
    
    expect(Env::get('TRUE_VAL'))->toBeTrue();
});

test('get parses boolean false values', function () {
    Env::clear();
    $_ENV['FALSE_VAL'] = 'false';
    
    expect(Env::get('FALSE_VAL'))->toBeFalse();
});

test('get parses null value', function () {
    Env::clear();
    $_ENV['NULL_VAL'] = 'null';
    
    expect(Env::get('NULL_VAL'))->toBeNull();
});

test('clear clears the cache', function () {
    $_ENV['CACHE_TEST'] = 'value';
    Env::get('CACHE_TEST');
    
    Env::clear();
    
    unset($_ENV['CACHE_TEST']);
    expect(Env::get('CACHE_TEST'))->toBeNull();
});



