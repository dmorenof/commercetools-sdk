<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class CustomObject extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'container',
        'createdAt',
        'id',
        'key',
        'lastModifiedAt',
        'value',
        'version',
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
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    /**
     * User-defined unique identifier of the CustomObject within the defined `container`.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Can be any JSON standard type, such as number, string, boolean, array, object, or a [common API data type](/api/types).
     *
     * - For values of type [Reference](ctp:api:type:Reference) the integrity of the data is not guaranteed. If the referenced object is deleted, the API does not delete the corresponding reference to it and the `value` points to a non-existing object in such case.
     */
    public mixed $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'container' => is_string($value) ? $this->container = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
