<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Azure;

final class ServiceBusDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'connectionString',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * SharedAccessKey is partially hidden on retrieval for security reasons.
     */
    public string $connectionString;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'connectionString' => is_string($value) ? $this->connectionString = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
