<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Core\Bootstrap\Application;

$app = Application::getInstance();
$discord = $app->bootDiscord();

return $discord;
