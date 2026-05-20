<?php

declare(strict_types=1);

namespace Core\Commands;

final class CommandRegistry
{
    private array $commands = [];

    public function register(Command $command): void
    {
        $this->commands[] = $command;
    }

    public function find(string $name): ?Command
    {
        foreach ($this->commands as $command) {
            if ($command->matches($name)) {
                return $command;
            }
        }

        return null;
    }

    public function all(): array
    {
        return $this->commands;
    }

    public function count(): int
    {
        return count($this->commands);
    }

    public function has(string $name): bool
    {
        return $this->find($name) !== null;
    }
}
