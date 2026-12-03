<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Duplicate;

final class AttributeValueError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'attribute',
        'code',
        'message',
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
