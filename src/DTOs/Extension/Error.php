<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class Error extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
        'extensionId',
        'message',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Error code caused by the Extension. For example, `InvalidField`.
     */
    public string $code;
    /**
     * Unique identifier of the Extension.
     */
    public string $extensionId;
    /**
     * User-defined unique identifier of the Extension.
     */
    public string $extensionKey;
    /**
     * Plain text description of the error.
     */
    public string $message;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            'extensionId' => is_string($value) ? $this->extensionId = $value : parent::assignMember($name, $value),
            'extensionKey' => is_string($value) ? $this->extensionKey = $value : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
