<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use App\Traits\HasEmbeds;
use App\Traits\HasPermissions;

/**
 * Base Command
 * 
 * You can create new methods here that will be available in all your commands.
 * This is useful for shared functionality across your bot commands.
 */
abstract class BaseCommand extends Command
{
    use HasEmbeds;
    use HasPermissions;

    protected function success(string $message): string
    {
        return "[" . trans('common.success') . "] {$message}";
    }

    protected function error(string $message): string
    {
        return "[" . trans('common.error') . "] {$message}";
    }

    protected function warning(string $message): string
    {
        return "[" . trans('common.warning') . "] {$message}";
    }

    protected function info(string $message): string
    {
        return "[" . trans('common.info') . "] {$message}";
    }

    protected function loading(string $message): string
    {
        return "[" . trans('common.loading') . "] {$message}";
    }

    protected function formatUsername(string $username, string $discriminator = ''): string
    {
        return $discriminator ? "{$username}#{$discriminator}" : $username;
    }

    protected function mention(string $userId): string
    {
        return "<@{$userId}>";
    }

    protected function channelMention(string $channelId): string
    {
        return "<#{$channelId}>";
    }

    protected function roleMention(string $roleId): string
    {
        return "<@&{$roleId}>";
    }
}
