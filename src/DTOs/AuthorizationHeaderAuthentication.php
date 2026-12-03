<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class AuthorizationHeaderAuthentication extends \CommercetoolsSDK\DTOs\HttpDestinationAuthentication
{
    public const array REQUIRED_FIELDS = [
        'headerValue',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Partially hidden on retrieval for security reasons.
     */
    public string $headerValue;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'headerValue' => is_string($value) ? $this->headerValue = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
