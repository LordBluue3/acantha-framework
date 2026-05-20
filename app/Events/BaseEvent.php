<?php

declare(strict_types=1);

namespace App\Events;

use Core\Events\Event;
use App\Traits\HasEmbeds;

/**
 * Base Event
 * 
 * You can create new methods here that will be available in all your events.
 * This is useful for shared functionality across your bot events.
 */
abstract class BaseEvent extends Event
{
    use HasEmbeds;

    protected function log(string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        echo "[{$timestamp}] {$message}\n";
    }

    protected function logInfo(string $message): void
    {
        $this->log("[INFO] {$message}");
    }

    protected function logWarning(string $message): void
    {
        $this->log("[WARNING] {$message}");
    }

    protected function logError(string $message): void
    {
        $this->log("[ERROR] {$message}");
    }

    protected function logSuccess(string $message): void
    {
        $this->log("[SUCCESS] {$message}");
    }
}
