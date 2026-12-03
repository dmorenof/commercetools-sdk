<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class AttributeNameDoesNotExistError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'invalidAttributeName',
    ];

    /**
     * Non-existent Attribute name.
     */
    public string $invalidAttributeName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'invalidAttributeName' => is_string($value) ? $this->invalidAttributeName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
