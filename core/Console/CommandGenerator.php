<?php

declare(strict_types=1);

namespace Core\Console;

final class CommandGenerator extends Generator
{
    protected function getStub(): string
    {
        return 'command.stub';
    }

    protected function getTargetPath(string $name): string
    {
        $className = $this->getClassName($name);
        return app_path("Commands/{$className}.php");
    }

    protected function getNamespace(): string
    {
        return 'App\\Commands';
    }

    protected function getSuffix(): string
    {
        return 'Command';
    }
}
