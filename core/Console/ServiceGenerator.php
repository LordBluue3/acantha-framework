<?php

declare(strict_types=1);

namespace Core\Console;

final class ServiceGenerator extends Generator
{
    protected function getStub(): string
    {
        return 'service.stub';
    }

    protected function getTargetPath(string $name): string
    {
        $className = $this->getClassName($name);
        return app_path("Services/{$className}.php");
    }

    protected function getNamespace(): string
    {
        return 'App\\Services';
    }

    protected function getSuffix(): string
    {
        return 'Service';
    }
}
