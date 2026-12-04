<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

/**
 * Represents a single error.
 */
class ErrorObject extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * One of the error codes that is listed on the [Errors](/errors) page.
     */
    public string $code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
