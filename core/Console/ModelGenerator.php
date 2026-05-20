<?php

declare(strict_types=1);

namespace Core\Console;

final class ModelGenerator extends Generator
{
    protected function getStub(): string
    {
        return 'model.stub';
    }

    protected function getTargetPath(string $name): string
    {
        $className = $this->getClassName($name);
        return app_path("Models/{$className}.php");
    }

    protected function getNamespace(): string
    {
        return 'App\\Models';
    }

    protected function getSuffix(): string
    {
        return '';
    }
}
