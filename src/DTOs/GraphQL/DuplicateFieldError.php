<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class DuplicateFieldError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'duplicateValue',
        'field',
    ];

    /**
     * Conflicting duplicate value.
     */
    public mixed $duplicateValue;
    /**
     * Name of the conflicting field.
     */
    public string $field;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
