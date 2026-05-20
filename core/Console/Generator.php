<?php

declare(strict_types=1);

namespace Core\Console;

abstract class Generator
{
    protected string $stubsPath;

    public function __construct()
    {
        $this->stubsPath = core_path('stubs');
    }

    abstract protected function getStub(): string;
    abstract protected function getTargetPath(string $name): string;
    abstract protected function getNamespace(): string;

    public function generate(string $name): bool
    {
        if (!$this->validateStub()) {
            return false;
        }

        $content = $this->buildContent($name);
        $path = $this->getTargetPath($name);

        if ($this->fileExists($path)) {
            $this->printError("File already exists: {$path}");
            return false;
        }

        $this->ensureDirectoryExists($path);
        $this->writeFile($path, $content);
        $this->printSuccess("Created: {$path}");

        return true;
    }

    private function validateStub(): bool
    {
        $stubPath = $this->getStubPath();

        if (!file_exists($stubPath)) {
            $this->printError("Stub file not found: {$stubPath}");
            return false;
        }

        return true;
    }

    private function buildContent(string $name): string
    {
        $stub = $this->loadStub();
        $className = $this->getClassName($name);

        return str_replace(
            ['{{namespace}}', '{{class}}'],
            [$this->getNamespace(), $className],
            $stub
        );
    }

    private function loadStub(): string
    {
        return file_get_contents($this->getStubPath());
    }

    private function getStubPath(): string
    {
        return $this->stubsPath . '/' . $this->getStub();
    }

    protected function getClassName(string $name): string
    {
        $parts = explode('/', $name);
        $className = end($parts);

        if (!$this->hasSuffix($className)) {
            $className .= $this->getSuffix();
        }

        return $className;
    }

    private function hasSuffix(string $name): bool
    {
        $suffix = $this->getSuffix();
        return str_ends_with($name, $suffix);
    }

    protected function getSuffix(): string
    {
        return '';
    }

    private function fileExists(string $path): bool
    {
        return file_exists($path);
    }

    private function ensureDirectoryExists(string $path): void
    {
        $directory = dirname($path);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }

    private function writeFile(string $path, string $content): void
    {
        file_put_contents($path, $content);
    }

    protected function printSuccess(string $message): void
    {
        echo "[OK] {$message}\n";
    }

    protected function printError(string $message): void
    {
        echo "[ERRO] {$message}\n";
    }
}
