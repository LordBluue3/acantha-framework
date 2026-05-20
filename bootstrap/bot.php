<?php

declare(strict_types=1);

use Core\Commands\CommandRegistry;
use Core\Events\EventRegistry;
use App\Commands\PingCommand;
use App\Commands\HelloCommand;
use App\Commands\HelpCommand;
use App\Commands\JobCommand;
use App\Events\ReadyEvent;
use App\Events\MessageEvent;

/**
 * Bot Bootstrap
 * 
 * This is where you register all your bot commands and events.
 * Add your custom commands and events here to make them available to the bot.
 */

$commands = new CommandRegistry();
$commands->register(new PingCommand());
$commands->register(new HelloCommand());
$commands->register(new HelpCommand($commands));
$commands->register(new JobCommand());

$events = new EventRegistry();
$events->register(new ReadyEvent());
$events->register(new MessageEvent($commands));

return [
    'commands' => $commands,
    'events' => $events,
];
