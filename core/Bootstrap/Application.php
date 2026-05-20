<?php

declare(strict_types=1);

namespace Core\Bootstrap;

use Dotenv\Dotenv;
use Discord\Discord;

final class Application
{
    private static ?self $instance = null;
    private Discord $discord;

    private function __construct()
    {
        $this->loadEnvironment();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function loadEnvironment(): void
    {
        $dotenv = Dotenv::createImmutable(base_path());
        $dotenv->load();
    }

    public function bootDiscord(): Discord
    {
        if (!isset($this->discord)) {
            $this->discord = $this->createDiscordInstance();
        }

        return $this->discord;
    }

    private function createDiscordInstance(): Discord
    {
        return new Discord([
            'token' => config('discord.token'),
            'intents' => config('discord.intents'),
        ]);
    }

    public function getDiscord(): Discord
    {
        return $this->discord;
    }
}
