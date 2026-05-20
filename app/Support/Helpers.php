<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Custom Helpers
 * 
 * This is a collection of custom helper functions for your bot.
 * Helpers are useful for utility functions that can be used anywhere in your code.
 */
final class Helpers
{
    public static function formatDiscordMessage(string $message): string
    {
        return trim($message);
    }

    public static function extractMentions(string $content): array
    {
        preg_match_all('/<@!?(\d+)>/', $content, $matches);
        return $matches[1] ?? [];
    }

    public static function isBot(string $username): bool
    {
        return str_ends_with($username, '[BOT]');
    }

    public static function sanitize(string $input): string
    {
        return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
}
