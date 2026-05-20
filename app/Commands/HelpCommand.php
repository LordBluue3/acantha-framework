<?php

declare(strict_types=1);

namespace App\Commands;

use App\Commands\BaseCommand;
use Core\Attributes\Command as CommandAttribute;
use Core\Commands\Command;
use Core\Commands\CommandRegistry;
use Discord\Parts\Channel\Message;
use Discord\Discord;

/**
 * Help Command
 * 
 * This command displays a list of all available bot commands.
 * Automatically generates the list based on registered commands.
 * 
 * php acantha make:command YourCommandName
 */
#[CommandAttribute(
    name: 'help',
    description: 'Mostra todos os comandos disponíveis',
    aliases: ['ajuda', 'h']
)]
final class HelpCommand extends BaseCommand
{
    public function __construct(
        private readonly CommandRegistry $registry
    ) {
        parent::__construct();
    }

    public function handle(Message $message, array $args, Discord $discord): void
    {
        $helpText = $this->buildHelpText();
        
        $this->sendInfoEmbed(
            $message->channel,
            trans('commands.help.title'),
            $helpText,
            $discord
        );
    }

    private function buildHelpText(): string
    {
        $commands = $this->registry->all();
        $prefix = config('discord.prefix');

        $text = "";

        foreach ($commands as $command) {
            $text .= $this->formatCommand($command, $prefix);
        }

        return $text;
    }

    private function formatCommand(Command $command, string $prefix): string
    {
        $name = $command->getName();
        $description = $command->getDescription();
        $aliases = $command->getAliases();

        $text = "**{$prefix}{$name}**";

        $text .= "\n{$description}\n\n";

        return $text;
    }

    private function formatAliases(array $aliases, string $prefix): string
    {
        $formattedAliases = array_map(
            fn($alias) => $prefix . $alias,
            $aliases
        );

        return " (aliases: " . implode(', ', $formattedAliases) . ")";
    }
}
