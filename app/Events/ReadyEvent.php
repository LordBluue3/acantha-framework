<?php

declare(strict_types=1);

namespace App\Events;

use App\Events\BaseEvent;
use Core\Attributes\Event as EventAttribute;
use Discord\Discord;

/**
 * Ready Event
 * 
 * This event is triggered when the bot successfully connects to Discord.
 * It's useful for initialization tasks and displaying bot startup information.
 * 
 * php acantha make:event YourEventName
 */
#[EventAttribute(event: 'ready')]
final class ReadyEvent extends BaseEvent
{
    public function handle(mixed $data, Discord $discord): void
    {
        $this->printBanner();
        $this->printBotInfo($discord);
    }

    private function printBanner(): void
    {
        echo "\n";
        echo "   █████╗  ██████╗ █████╗ ███╗   ██╗████████╗██╗  ██╗ █████╗ \n";
        echo "  ██╔══██╗██╔════╝██╔══██╗████╗  ██║╚══██╔══╝██║  ██║██╔══██╗\n";
        echo "  ███████║██║     ███████║██╔██╗ ██║   ██║   ███████║███████║\n";
        echo "  ██╔══██║██║     ██╔══██║██║╚██╗██║   ██║   ██╔══██║██╔══██║\n";
        echo "  ██║  ██║╚██████╗██║  ██║██║ ╚████║   ██║   ██║  ██║██║  ██║\n";
        echo "  ╚═╝  ╚═╝ ╚═════╝╚═╝  ╚═╝╚═╝  ╚═══╝   ╚═╝   ╚═╝  ╚═╝╚═╝  ╚═╝\n";
        echo "\n";
        echo "  " . trans('bot.framework_tagline') . "\n";
        echo "\n";
    }

    private function printBotInfo(Discord $discord): void
    {
        $username = $discord->user->username;
        $appName = env('APP_NAME', 'Bot');
        
        echo trans('bot.logged_as', ['username' => $username]) . "\n";
        echo trans('bot.ready', ['name' => $appName]) . "\n";
    }
}
