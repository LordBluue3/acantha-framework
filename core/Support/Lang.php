<?php

declare(strict_types=1);

namespace Core\Support;

final class Lang
{
    private static ?self $instance = null;
    private array $translations = [];
    private string $locale;

    private function __construct()
    {
        $this->locale = env('APP_LOCALE', 'pt-br');
        $this->loadTranslations();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function loadTranslations(): void
    {
        $langPath = base_path("config/lang/{$this->locale}.php");

        if (!file_exists($langPath)) {
            $langPath = base_path('config/lang/pt-br.php');
        }

        $this->translations = require $langPath;
    }

    public function get(string $key, array $replace = []): string
    {
        $keys = explode('.', $key);
        $value = $this->translations;

        foreach ($keys as $part) {
            if (!isset($value[$part])) {
                return $key;
            }
            $value = $value[$part];
        }

        if (!is_string($value)) {
            return $key;
        }

        foreach ($replace as $search => $replaceWith) {
            $value = str_replace(":{$search}", (string) $replaceWith, $value);
        }

        return $value;
    }

    public function setLocale(string $locale): void
    {
        $this->locale = $locale;
        $this->loadTranslations();
    }

    public function getLocale(): string
    {
        return $this->locale;
    }
}
