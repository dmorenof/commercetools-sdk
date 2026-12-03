<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class DuplicateAttributeValueError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'attribute',
        'code',
    ];

    public \CommercetoolsSDK\DTOs\Attribute $attribute;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribute' => $value instanceof \stdClass ? $this->attribute = new \CommercetoolsSDK\DTOs\Attribute($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
