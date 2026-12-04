<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Indicates the source and method that indirectly created or modified the resource. This is present on resources created or updated after 1 April 2024.
 */
final class Attribution extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'source',
    ];

    /**
     * `id` of the [API Client](ctp:api:type:ApiClient) that created or modified the resource.
     */
    public string $clientId;
    public \CommercetoolsSDK\Enums\AttributionSource $source;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'clientId' => is_string($value) ? $this->clientId = $value : parent::assignMember($name, $value),
            'source' => is_string($value) ? $this->source = \CommercetoolsSDK\Enums\AttributionSource::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
