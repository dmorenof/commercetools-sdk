<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class ExtensionNoResponseError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'extensionId',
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
