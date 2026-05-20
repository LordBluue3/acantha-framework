<?php

declare(strict_types=1);

namespace Core\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class BelongsTo
{
    public function __construct(
        public string $model,
        public string $foreignKey,
        public string $ownerKey = 'id'
    ) {}
}
