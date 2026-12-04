<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Represents a single error. Multiple errors may be included in an [ErrorResponse](ctp:api:type:ErrorResponse).
 */
class ErrorObject extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Error identifier.
     */
    public string $code;
    /**
     * Plain text description of the cause of the error.
     */
    public string $message;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
