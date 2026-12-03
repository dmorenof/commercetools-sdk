<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class NoResponseError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'extensionId',
        'message',
    ];

    /**
     * Unique identifier of the API Extension.
     */
    public string $extensionId;
    /**
     * User-defined unique identifier of the API Extension, if available.
     */
    public string $extensionKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'extensionId' => is_string($value) ? $this->extensionId = $value : parent::assignMember($name, $value),
            'extensionKey' => is_string($value) ? $this->extensionKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
