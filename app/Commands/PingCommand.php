<?php

declare(strict_types=1);

namespace App\Commands;

use App\Commands\BaseCommand;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

/**
 * Ping Command
 * 
 * This command checks the bot's latency by measuring response time.
 * Useful for testing bot connectivity and performance.
 * 
 * php acantha make:command YourCommandName
 */
#[CommandAttribute(
    name: 'ping',
    description: 'Responde com Pong!',
    aliases: ['p']
)]
final class PingCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $start = microtime(true);
        
        $message->channel->sendMessage('Pong!')->then(function ($sentMessage) use ($start) {
            $latency = round((microtime(true) - $start) * 1000);
            
            $response = trans('commands.ping.response', ['latency' => $latency]);
            
            $sentMessage->delete()->then(function () use ($sentMessage, $response) {
                $sentMessage->channel->sendMessage($response);
            });
        });
    }
}
