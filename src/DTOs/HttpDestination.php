<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class HttpDestination extends \CommercetoolsSDK\DTOs\Extension\Destination
{
    public const array REQUIRED_FIELDS = [
        'type',
        'url',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\HttpDestinationAuthentication $authentication;
    /**
     * URL to the target destination.
     */
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
