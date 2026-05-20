<?php

declare(strict_types=1);

namespace App\Services;

use Core\Services\Service;

/**
 * Example Service
 * 
 * This is an example service showing how to create reusable business logic.
 * Services are useful for organizing code that doesn't belong in commands or events.
 * 
 * php acantha make:service YourServiceName
 */
final class ExampleService extends Service
{
    public function formatUserGreeting(string $username): string
    {
        $hour = (int) date('H');
        
        $greeting = match (true) {
            $hour >= 6 && $hour < 12 => trans('services.example.good_morning'),
            $hour >= 12 && $hour < 18 => trans('services.example.good_afternoon'),
            default => trans('services.example.good_evening'),
        };
        
        return "{$greeting}, {$username}!";
    }
    
    public function generateRandomColor(): string
    {
        return sprintf('#%06X', mt_rand(0, 0xFFFFFF));
    }
    
    public function calculatePercentage(int $value, int $total): float
    {
        if ($total === 0) {
            return 0.0;
        }
        
        return round(($value / $total) * 100, 2);
    }
    
    public function truncateText(string $text, int $maxLength = 100): string
    {
        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }
        
        return mb_substr($text, 0, $maxLength - 3) . '...';
    }
    
    public function isWeekend(): bool
    {
        $dayOfWeek = (int) date('N');
        return $dayOfWeek >= 6;
    }
}
