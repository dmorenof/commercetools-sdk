<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class NameDoesNotExistError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'invalidAttributeName',
        'message',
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
