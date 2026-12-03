<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class ConcurrentModificationError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];

    /**
     * Current version of the resource.
     * Format: int64
     */
    public int $currentVersion;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currentVersion' => is_int($value) ? $this->currentVersion = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
