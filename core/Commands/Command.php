<?php

declare(strict_types=1);

namespace Core\Commands;

use Discord\Parts\Channel\Message;
use Discord\Discord;
use ReflectionClass;

abstract class Command
{
    protected string $name;
    protected string $description = '';
    protected array $aliases = [];

    public function __construct()
    {
        $this->loadFromAttributes();
    }

    abstract public function handle(Message $message, array $args, Discord $discord): void;

    private function loadFromAttributes(): void
    {
        $reflection = new ReflectionClass($this);
        $attributes = $reflection->getAttributes(\Core\Attributes\Command::class);

        if (!empty($attributes)) {
            $commandAttr = $attributes[0]->newInstance();
            $this->name = $commandAttr->name;
            $this->description = $commandAttr->description;
            $this->aliases = $commandAttr->aliases;
        }
    }

    final public function getName(): string
    {
        return $this->name;
    }

    final public function getDescription(): string
    {
        return $this->description;
    }

    final public function getAliases(): array
    {
        return $this->aliases;
    }

    final public function matches(string $command): bool
    {
        if ($command === $this->name) {
            return true;
        }

        return in_array($command, $this->aliases, true);
    }
}
