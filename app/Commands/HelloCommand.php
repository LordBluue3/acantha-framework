<?php

declare(strict_types=1);

namespace App\Commands;

use App\Commands\BaseCommand;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

/**
 * Hello Command
 * 
 * This command greets the user with a personalized message.
 * A simple example of how to interact with users and access message data.
 * 
 * php acantha make:command YourCommandName
 */
#[CommandAttribute(
    name: 'hello',
    description: 'Saúda o usuário',
    aliases: ['ola', 'hi']
)]
final class HelloCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $username = $message->author->username;
        
        $response = trans('commands.hello.response', [
            'username' => $username
        ]);
        
        $message->channel->sendMessage($response);
    }
}
