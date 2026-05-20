<?php

declare(strict_types=1);

use Core\Events\Event;
use Core\Attributes\Event as EventAttribute;
use Discord\Discord;

#[EventAttribute(event: 'test_event')]
class TestEvent extends Event
{
    public function handle(mixed $data, Discord $discord): void
    {
    }
}

test('Event can be instantiated', function () {
    $event = new TestEvent();
    
    expect($event)->toBeInstanceOf(Event::class);
});

test('Event loads event name from attribute', function () {
    $event = new TestEvent();
    
    expect($event->getEvent())->toBe('test_event');
});

test('Event has handle method', function () {
    expect(method_exists(TestEvent::class, 'handle'))->toBeTrue();
});

