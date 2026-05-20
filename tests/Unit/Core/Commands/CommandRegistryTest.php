<?php

declare(strict_types=1);

use Core\Commands\CommandRegistry;
use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(name: 'test', description: 'Test command')]
class TestCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
    }
}

beforeEach(function () {
    $this->registry = new CommandRegistry();
});

test('register adds command to registry', function () {
    $command = new TestCommand();
    
    $this->registry->register($command);
    
    expect($this->registry->has('test'))->toBeTrue();
});

test('find returns registered command', function () {
    $command = new TestCommand();
    $this->registry->register($command);
    
    $found = $this->registry->find('test');
    
    expect($found)->toBe($command);
});

test('find returns null for unregistered command', function () {
    $found = $this->registry->find('nonexistent');
    
    expect($found)->toBeNull();
});

test('all returns all registered commands', function () {
    $command1 = new TestCommand();
    $this->registry->register($command1);
    
    $all = $this->registry->all();
    
    expect($all)->toBeArray();
    expect($all)->toHaveCount(1);
});

test('count returns number of registered commands', function () {
    $command = new TestCommand();
    $this->registry->register($command);
    
    expect($this->registry->count())->toBe(1);
});

test('has returns true for registered command', function () {
    $command = new TestCommand();
    $this->registry->register($command);
    
    expect($this->registry->has('test'))->toBeTrue();
});

test('has returns false for unregistered command', function () {
    expect($this->registry->has('nonexistent'))->toBeFalse();
});
