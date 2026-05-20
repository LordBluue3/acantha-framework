<?php

declare(strict_types=1);

use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(name: 'ping', description: 'Ping command', aliases: ['p'])]
class PingTestCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
    }
}

test('command loads name from attribute', function () {
    $command = new PingTestCommand();
    
    expect($command->getName())->toBe('ping');
});

test('command loads description from attribute', function () {
    $command = new PingTestCommand();
    
    expect($command->getDescription())->toBe('Ping command');
});

test('command loads aliases from attribute', function () {
    $command = new PingTestCommand();
    
    expect($command->getAliases())->toBe(['p']);
});

test('matches returns true for exact name', function () {
    $command = new PingTestCommand();
    
    expect($command->matches('ping'))->toBeTrue();
});

test('matches returns true for alias', function () {
    $command = new PingTestCommand();
    
    expect($command->matches('p'))->toBeTrue();
});

test('matches returns false for non-matching name', function () {
    $command = new PingTestCommand();
    
    expect($command->matches('pong'))->toBeFalse();
});

test('command has handle method', function () {
    expect(PingTestCommand::class)->toHaveMethod('handle');
});
