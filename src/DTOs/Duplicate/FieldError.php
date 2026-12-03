<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Duplicate;

final class FieldError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'duplicateValue',
        'field',
        'message',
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
