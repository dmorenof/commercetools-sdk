<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * Metadata about a requested [Attribute](ctp:api:type:AttributeDefinition), derived from the [ProductType](ctp:api:type:ProductType).
 */
final class AttributesAttributeMetadata extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'label',
        'name',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $label;
    /**
     * Name of the Attribute as defined in the [ProductType](ctp:api:type:ProductType).
     */
    public string $name;
    /**
     * Name of the [AttributeType](ctp:api:type:AttributeType), for example `boolean`, `text`, `ltext`, `enum`, `lenum`, `number`, `money`, `date`, `time`, `datetime`, `reference`, `set`, or `nested`.
     */
    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
