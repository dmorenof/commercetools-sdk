<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Import;

/**
 * The `data` of the [Import Container Deleted Event](ctp:api:type:ImportContainerDeletedEvent).
 */
final class ContainerDeletedEventData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'version',
    ];

    /**
     * The `key` of the deleted Import Container.
     */
    public string $key;
    /**
     * The `version` of the deleted Import Container.
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
