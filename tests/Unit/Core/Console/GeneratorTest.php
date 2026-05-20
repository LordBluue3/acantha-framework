<?php

declare(strict_types=1);

use Core\Console\CommandGenerator;
use Core\Console\EventGenerator;
use Core\Console\JobGenerator;
use Core\Console\ServiceGenerator;
use Core\Console\ModelGenerator;

test('CommandGenerator can be instantiated', function () {
    $generator = new CommandGenerator();
    
    expect($generator)->toBeInstanceOf(CommandGenerator::class);
});

test('EventGenerator can be instantiated', function () {
    $generator = new EventGenerator();
    
    expect($generator)->toBeInstanceOf(EventGenerator::class);
});

test('JobGenerator can be instantiated', function () {
    $generator = new JobGenerator();
    
    expect($generator)->toBeInstanceOf(JobGenerator::class);
});

test('ServiceGenerator can be instantiated', function () {
    $generator = new ServiceGenerator();
    
    expect($generator)->toBeInstanceOf(ServiceGenerator::class);
});

test('ModelGenerator can be instantiated', function () {
    $generator = new ModelGenerator();
    
    expect($generator)->toBeInstanceOf(ModelGenerator::class);
});

