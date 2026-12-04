<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class ObjectDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'container',
        'key',
        'value',
    ];

    protected const array VALIDATION = [
        'container' => [
            'pattern' => '^[-_~.a-zA-Z0-9]+$',
        ],
        'key' => [
            'minLength' => 1,
            'maxLength' => 256,
            'pattern' => '^[-_~.a-zA-Z0-9]+$',
        ],
    ];

    /**
     * Namespace to group CustomObjects.
     */
    public string $container {
        set {
            $this->assigning('container', $value);
            $this->container = $value;
        }
    }
    /**
     * User-defined unique identifier of the CustomObject within the defined `container`.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Can be any JSON standard type, such as number, string, boolean, array, object, or a [common API data type](/api/types).
     *
     * - Fields within `value` that have `null` values **are not saved**.
     * - For values of type [Reference](ctp:api:type:Reference) the integrity of the data is not guaranteed. If the referenced object is deleted, the API does not delete the corresponding reference to it and the `value` points to a non-existing object in such case.
     */
    public mixed $value;
    /**
     * Current version of the CustomObject.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'container' => is_string($value) ? $this->container = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
