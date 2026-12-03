<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class LockedFieldError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'field',
        'message',
    ];

    /**
     * Field that is currently locked.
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
