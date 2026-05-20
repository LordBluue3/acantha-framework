<?php

declare(strict_types=1);

namespace Core\Events;

use Discord\Discord;
use ReflectionClass;

abstract class Event
{
    protected string $event;

    public function __construct()
    {
        $this->loadFromAttributes();
    }

    abstract public function handle(mixed $data, Discord $discord): void;

    private function loadFromAttributes(): void
    {
        $reflection = new ReflectionClass($this);
        $attributes = $reflection->getAttributes(\Core\Attributes\Event::class);

        if (!empty($attributes)) {
            $eventAttr = $attributes[0]->newInstance();
            $this->event = $eventAttr->event;
        }
    }

    final public function getEvent(): string
    {
        return $this->event;
    }
}
