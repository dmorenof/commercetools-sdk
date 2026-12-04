<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * `ContainerAndKey` is specific to [Custom Objects](ctp:api:type:CustomObject). Custom Objects are grouped into containers, which can be used like namespaces. Within a given container, a user-defined key can be used to uniquely identify resources.
 */
final class ContainerAndKey extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'container',
        'key',
    ];

    /**
     * Namespace to group [Custom Objects](ctp:api:type:CustomObject).
     */
    public string $container;
    /**
     * User-defined identifier that is unique within the given container.
     */
    public string $key;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'container' => is_string($value) ? $this->container = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
