<?php

declare(strict_types=1);

namespace Core\Console;

final class JobGenerator extends Generator
{
    protected function getStub(): string
    {
        return 'job.stub';
    }

    protected function getTargetPath(string $name): string
    {
        $className = $this->getClassName($name);
        return app_path("Jobs/{$className}.php");
    }

    protected function getNamespace(): string
    {
        return 'App\\Jobs';
    }

    protected function getSuffix(): string
    {
        return 'Job';
    }
}
