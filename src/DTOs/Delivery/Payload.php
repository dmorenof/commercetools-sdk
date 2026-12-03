<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Delivery;

class Payload extends \CommercetoolsSDK\DTOs\Subscription\Notification
{
    public const array REQUIRED_FIELDS = [
        'notificationType',
        'projectKey',
        'resource',
    ];

    /**
     * `key` of the [Project](ctp:api:type:Project).
     * Useful for processing notifications if the Destination receives them from multiple Projects.
     */
    public string $projectKey;
    public \CommercetoolsSDK\DTOs\Reference $resource;
    public \CommercetoolsSDK\DTOs\UserProvidedIdentifiers $resourceUserProvidedIdentifiers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'projectKey' => is_string($value) ? $this->projectKey = $value : parent::assignMember($name, $value),
            'resourceUserProvidedIdentifiers' => $value instanceof \stdClass ? $this->resourceUserProvidedIdentifiers = new \CommercetoolsSDK\DTOs\UserProvidedIdentifiers($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
