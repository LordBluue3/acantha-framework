<?php

declare(strict_types=1);

use Discord\WebSockets\Intents;

return [
    'token' => env('DISCORD_TOKEN'),
    'intents' => Intents::getDefaultIntents() | Intents::MESSAGE_CONTENT,
    'prefix' => env('COMMAND_PREFIX', '!'),
];
