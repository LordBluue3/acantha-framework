<?php

declare(strict_types=1);

use Core\Events\EventRegistry;
use Core\Events\Event;
use Core\Attributes\Event as EventAttribute;
use Discord\Discord;

#[EventAttribute(event: 'test_registry_event')]
class TestRegistryEvent extends Event
{
    public function handle(mixed $data, Discord $discord): void
    {
    }
}

test('EventRegistry can be instantiated', function () {
    $discord = null;
    $registry = new EventRegistry($discord);
    
    expect($registry)->toBeInstanceOf(EventRegistry::class);
});

test('EventRegistry has register method', function () {
    expect(method_exists(EventRegistry::class, 'register'))->toBeTrue();
});

test('EventRegistry has registerAll method', function () {
    expect(method_exists(EventRegistry::class, 'registerAll'))->toBeTrue();
});
