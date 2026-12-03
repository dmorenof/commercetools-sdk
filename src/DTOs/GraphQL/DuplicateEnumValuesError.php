<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class DuplicateEnumValuesError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'duplicates',
    ];

    /**
     * Duplicate keys.
     */
    public \CommercetoolsSDK\Collections\StringCollection $duplicates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'duplicates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->duplicates = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
