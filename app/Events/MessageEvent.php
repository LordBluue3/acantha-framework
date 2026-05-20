<?php

declare(strict_types=1);

namespace App\Events;

use App\Events\BaseEvent;
use Core\Attributes\Event as EventAttribute;
use Core\Commands\CommandRegistry;
use Discord\Parts\Channel\Message;
use Discord\Discord;
use Discord\WebSockets\Event as DiscordEvent;

/**
 * Message Event
 * 
 * This event is triggered when a message is sent in any channel the bot can see.
 * It's responsible for processing commands and handling message-based interactions.
 * 
 * php acantha make:event YourEventName
 */
#[EventAttribute(event: DiscordEvent::MESSAGE_CREATE)]
final class MessageEvent extends BaseEvent
{
    public function __construct(
        private readonly CommandRegistry $commands
    ) {
        parent::__construct();
    }

    public function handle(mixed $data, Discord $discord): void
    {
        if (!($data instanceof Message)) {
            return;
        }

        if ($this->shouldIgnore($data)) {
            return;
        }

        $this->processCommand($data, $discord);
    }

    private function shouldIgnore(Message $message): bool
    {
        return $message->author?->bot ?? false;
    }

    private function processCommand(Message $message, Discord $discord): void
    {
        $prefix = config('discord.prefix');

        if (!$this->hasPrefix($message->content, $prefix)) {
            return;
        }

        $parsedCommand = $this->parseCommand($message->content, $prefix);
        $command = $this->commands->find($parsedCommand['name']);

        if ($command !== null) {
            $command->handle($message, $parsedCommand['args'], $discord);
        }
    }

    private function hasPrefix(string $content, string $prefix): bool
    {
        return str_starts_with($content, $prefix);
    }

    private function parseCommand(string $content, string $prefix): array
    {
        $withoutPrefix = substr($content, strlen($prefix));
        $parts = explode(' ', $withoutPrefix);
        $name = array_shift($parts);

        return [
            'name' => $name,
            'args' => $parts,
        ];
    }
}
