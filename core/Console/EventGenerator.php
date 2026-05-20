<?php

declare(strict_types=1);

namespace Core\Console;

final class EventGenerator extends Generator
{
    protected function getStub(): string
    {
        return 'event.stub';
    }

    protected function getTargetPath(string $name): string
    {
        $className = $this->getClassName($name);
        return app_path("Events/{$className}.php");
    }

    protected function getNamespace(): string
    {
        return 'App\\Events';
    }

    protected function getSuffix(): string
    {
        return 'Event';
    }
}
