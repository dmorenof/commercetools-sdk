<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class IronMqDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'type',
        'uri',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
