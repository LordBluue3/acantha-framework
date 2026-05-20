<?php

declare(strict_types=1);

namespace Core\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final class Command
{
    public function __construct(
        public readonly string $name,
        public readonly string $description = '',
        public readonly array $aliases = []
    ) {
    }
}
