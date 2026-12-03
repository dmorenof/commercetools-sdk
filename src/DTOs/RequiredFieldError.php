<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class RequiredFieldError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'field',
        'message',
    ];

    /**
     * Name of the field missing the value.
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
