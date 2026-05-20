<?php

declare(strict_types=1);

namespace Core\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class SoftDeletes
{
    public function __construct(
        public string $column = 'deleted_at'
    ) {}
}
