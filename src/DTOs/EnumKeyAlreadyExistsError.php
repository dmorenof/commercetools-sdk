<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class EnumKeyAlreadyExistsError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'conflictingAttributeName',
        'conflictingEnumKey',
        'message',
    ];

    /**
     * Name of the conflicting Attribute.
     */
    public string $conflictingAttributeName;
    /**
     * Conflicting enum key.
     */
    public string $conflictingEnumKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'conflictingAttributeName' => is_string($value) ? $this->conflictingAttributeName = $value : parent::assignMember($name, $value),
            'conflictingEnumKey' => is_string($value) ? $this->conflictingEnumKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
