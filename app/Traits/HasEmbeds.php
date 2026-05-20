<?php

declare(strict_types=1);

namespace App\Traits;

use Discord\Builders\MessageBuilder;
use Discord\Parts\Embed\Embed;
use Discord\Parts\Channel\Channel;
use Discord\Discord;

/**
 * HasEmbeds Trait
 * 
 * This trait provides methods to send beautiful Discord embeds.
 * Embeds are useful for creating rich, formatted messages with colors and structure.
 */
trait HasEmbeds
{
    protected function sendEmbed(Channel $channel, string $title, string $description, int $color = 0x3498db, ?Discord $discord = null): void
    {
        $discordInstance = $discord ?? $channel->discord;
        
        if (!$discordInstance) {
            $channel->sendMessage("**{$title}**\n\n{$description}");
            return;
        }
        
        $embed = new Embed($discordInstance);
        $embed->setTitle($title);
        $embed->setDescription($description);
        $embed->setColor($color);
        $embed->setTimestamp(time());

        $message = MessageBuilder::new()->addEmbed($embed);
        $channel->sendMessage($message);
    }

    protected function sendSuccessEmbed(Channel $channel, string $title, string $description, ?Discord $discord = null): void
    {
        $this->sendEmbed($channel, $title, $description, 0x2ecc71, $discord);
    }

    protected function sendErrorEmbed(Channel $channel, string $title, string $description, ?Discord $discord = null): void
    {
        $this->sendEmbed($channel, $title, $description, 0xe74c3c, $discord);
    }

    protected function sendWarningEmbed(Channel $channel, string $title, string $description, ?Discord $discord = null): void
    {
        $this->sendEmbed($channel, $title, $description, 0xf39c12, $discord);
    }

    protected function sendInfoEmbed(Channel $channel, string $title, string $description, ?Discord $discord = null): void
    {
        $this->sendEmbed($channel, $title, $description, 0x3498db, $discord);
    }
}
