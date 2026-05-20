<?php

declare(strict_types=1);

$discord = require __DIR__ . '/bootstrap/app.php';
$providers = require __DIR__ . '/bootstrap/bot.php';

$providers['events']->registerAll($discord);

echo "Iniciando bot...\n";
$discord->run();
