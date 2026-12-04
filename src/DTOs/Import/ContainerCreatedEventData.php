<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Import;

/**
 * The `data` of the [Import Container Created Event](ctp:api:type:ImportContainerCreatedEvent).
 */
final class ContainerCreatedEventData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'key',
        'lastModifiedAt',
        'version',
    ];

    /**
     * Date and time (UTC) the Import Container was created.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * The `key` of the created Import Container.
     */
    public string $key;
    /**
     * Date and time (UTC) the Import Container was last updated.
     * Format: date-time
     */
    public string $lastModifiedAt;
    /**
     * The `version` of the created Import Container.
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
