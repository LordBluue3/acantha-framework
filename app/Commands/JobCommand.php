<?php

declare(strict_types=1);

namespace App\Commands;

use Discord\Parts\Channel\Message;
use Discord\Discord;
use Core\Attributes\Command as CommandAttribute;
use App\Jobs\ExampleJob;

use function dispatch;

/**
 * Job Command
 * 
 * This command demonstrates how to dispatch jobs to the queue system.
 * Shows how to send time-consuming tasks to background processing.
 * 
 * php acantha make:command YourCommandName
 */
#[CommandAttribute(
    name: 'job',
    description: 'Exemplo de como usar o sistema de filas'
)]
final class JobCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $jobMessage = $args[0] ?? 'Job de exemplo executado!';
        
        $job = new ExampleJob($jobMessage);
        $jobId = dispatch($job);
        
        $response = trans('commands.job.dispatched', ['id' => $jobId]);
        $message->channel->sendMessage($response);
    }
}
