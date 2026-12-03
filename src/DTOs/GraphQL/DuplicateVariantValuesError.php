<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class DuplicateVariantValuesError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'variantValues',
    ];

    public \CommercetoolsSDK\DTOs\Variant\Values $variantValues;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'variantValues' => $value instanceof \stdClass ? $this->variantValues = new \CommercetoolsSDK\DTOs\Variant\Values($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
