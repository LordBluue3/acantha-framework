<?php

declare(strict_types=1);

namespace Core\Events;

use Discord\Discord;

final class EventRegistry
{
    private array $events = [];

    public function register(Event $event): void
    {
        $this->events[] = $event;
    }

    public function registerAll(Discord $discord): void
    {
        foreach ($this->events as $event) {
            $this->bindEvent($event, $discord);
        }
    }

    private function bindEvent(Event $event, Discord $discord): void
    {
        $discord->on($event->getEvent(), function ($data) use ($event, $discord) {
            $event->handle($data, $discord);
        });
    }

    public function all(): array
    {
        return $this->events;
    }

    public function count(): int
    {
        return count($this->events);
    }
}
