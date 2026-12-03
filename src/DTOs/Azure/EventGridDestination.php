<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Azure;

final class EventGridDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'accessKey',
        'type',
        'uri',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Partially hidden on retrieval for security reasons.
     */
    public string $accessKey;
    /**
     * URI of the topic.
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accessKey' => is_string($value) ? $this->accessKey = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
